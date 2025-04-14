<?php

namespace App\Http\Controllers;

use App\Exports\GeneralExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ReportWriterController extends Controller
{
    public function index()
    {
        $collections = collect(DB::connection('mongodb')->getMongoDB()->listCollections())
            ->map(fn($collection) => $collection->getName())
            ->sort()
            ->values(); // Reset indeks array untuk mengelakkan "gaps"

        if (Gate::check('isSecretariatAndAdmin')) {
            return view('report.report-writer')->with('collections', $collections);
        }
    }

    public function getFields(Request $request)
    {
        try {
            $collectionName = $request->collection;
            $joins = $request->joins ?? []; // Ambil hubungan join yang dipilih

            $collections = [$collectionName, ...$joins]; // Gabungkan koleksi utama + join

            $fields = [];

            foreach ($collections as $collection) {
                $firstRecord = DB::connection('mongodb')->collection($collection)->first();
                if ($firstRecord) {
                    $fields[$collection] = array_keys($firstRecord);
                } else {
                    $fields[$collection] = [];
                }
            }

            return response()->json([
                'status' => 'success',
                'fields' => $fields
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }


    public function getAvailableJoins(Request $request)
    {
        try {
            $primaryTable = $request->primary_table;
            $modelNamespace = $this->getModelNamespace($primaryTable);

            if (!$modelNamespace) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Model for $primaryTable not found"
                ], 404);
            }

            $modelInstance = new $modelNamespace;

            // Pastikan model ada function `getRelationships`
            if (!method_exists($modelInstance, 'getRelationships')) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Model for $primaryTable does not support relationship detection."
                ], 500);
            }
            $relations = $modelInstance->getRelationships();
            $availableJoins = [];

            foreach ($relations as $relation) {
                $relatedModelClass = $relation['related_model'];

                if (class_exists($relatedModelClass)) {
                    $relatedModelInstance = new $relatedModelClass;

                    $availableJoins[] = [
                        'relation_name' => $relation['relation_name'],
                        'table' => $relatedModelInstance->getTable(), // Ambil nama collection dalam MongoDB
                        'localField' => $relation['foreign_key'],
                        'foreignField' => '_id'
                    ];
                }
            }
            return response()->json(['relations' => $availableJoins]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function getModelNamespace($table)
    {
        $baseNamespace = "App\\Models"; // Base namespace tanpa trailing backslash
        $basePath = app_path('Models'); // Path root untuk model

        // Normalize nama table ke bentuk yang boleh match model
        $tableSingular = Str::singular($table); // system_settings -> system_setting (Laravel default behavior)
        $tableSingularUnderscore = ucfirst($tableSingular); // system_setting -> System_setting
        $tableOriginalUnderscore = ucfirst($table); // system_settings -> System_settings
        $tableCamelCase = ucfirst(Str::camel($table)); // system_settings -> SystemSettings

        // Dapatkan semua fail PHP dalam `app/Models/`
        $modelFiles = collect(\File::allFiles($basePath))->map(function ($file) use ($basePath, $baseNamespace) {
            // Dapatkan path relatif dan buang `.php`
            $relativePath = str_replace([$basePath, '/', '.php'], ['', '\\', ''], $file->getPathname());

            // Buang `\\` berlebihan dan pastikan namespace betul
            return preg_replace('/\\\\+/', '\\', trim($baseNamespace . '\\' . $relativePath, '\\'));
        });

        // Cari model yang match dengan nama table (case-insensitive)
        $matchedModel = $modelFiles->first(function ($modelClass) use ($tableSingularUnderscore, $tableOriginalUnderscore, $tableCamelCase) {
            return strtolower(class_basename($modelClass)) === strtolower($tableSingularUnderscore) ||
                strtolower(class_basename($modelClass)) === strtolower($tableOriginalUnderscore) ||
                strtolower(class_basename($modelClass)) === strtolower($tableCamelCase);
        });

        return $matchedModel ?? null;
    }

    public function generateReport(Request $request)
    {
        // try {
            // Validate input
            $validator = Validator::make($request->all(), [
                'primary_table' => 'required|string',
                'joins' => 'nullable|array',
                'joins.*.table' => 'required_with:joins|string',
                'joins.*.localField' => 'required_with:joins|string',
                'joins.*.foreignField' => 'required_with:joins|string',
                'joins.*.alias' => 'required_with:joins|string',
                'columns' => 'nullable|array',
                'filters' => 'nullable|array',
                'sort_by' => 'nullable|string',
                'sort_order' => 'nullable|string|in:asc,desc',
                'limit' => 'nullable'
            ]);

            if ($validator->fails()) {
                // Show missing parameters
                dd($validator->errors()->toArray());
            
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $primaryTable = $request->primary_table;
            $pipeline = [];
            // Convert string ObjectId fields to real ObjectId (if needed)
            $pipeline[] = [
                '$addFields' => [
                    'event_id' => ['$toObjectId' => '$event_id'] // Convert event_id if needed
                ]
            ];
    
            // Add MongoDB `$lookup` for joins
            if ($request->has('joins')) {
                foreach ($request->joins as $join) {
                    $pipeline[] = [
                        '$lookup' => [
                            'from' => $join['table'],
                            'localField' =>$join['foreignField'],
                            'foreignField' => $join['localField'],
                            'as' => $join['alias']
                        ]
                    ];
                }
            }

            // Apply filters (Ensure amount is treated as a number)
            if ($request->has('filters')) {
                $matchConditions = [];
                foreach ($request->filters as $filter) {
                    if (isset($filter['column'], $filter['operator'], $filter['value'])) {
                        $value = is_numeric($filter['value']) ? (float) $filter['value'] : $filter['value'];
                        $matchConditions[$filter['column']] = [
                            $this->convertOperator($filter['operator']) => $value
                        ];
                    }
                }
                if (!empty($matchConditions)) {
                    $pipeline[] = ['$match' => $matchConditions];
                }
            }
    
            // Apply sorting
            if ($request->has('sort_by')) {
                $pipeline[] = [
                    '$sort' => [$request->sort_by => $request->sort_order === 'desc' ? -1 : 1]
                ];
            }
    
            // Apply limit
            if ($request->has('limit')) {
                $pipeline[] = ['$limit' => $request->limit];
            }

            // Apply field selection using `$project`
            if ($request->has('columns') && count($request->columns) > 0) {
                $projectFields = [];
                // Remove "users." prefix from all column names
                $cleanedColumns = array_map(function ($column) use ($primaryTable) {
                    return str_replace($primaryTable.'.', '', $column);
                }, $request->columns);

                // Debugging to check the updated column names
                foreach ($cleanedColumns as $column) {
                    $projectFields[$column] = 1;
                }
                $pipeline[] = ['$project' => $projectFields];
            }

            // Execute the query
            $results = DB::connection('mongodb')->collection($primaryTable)->raw(function ($collection) use ($pipeline) {
                return $collection->aggregate($pipeline);
            });

            // Convert cursor to array once
            $resultsArray = collect(iterator_to_array($results));
            $resultsCollection = collect($resultsArray);

            // return response()->json([
            //     'status' => 'success',
            //     'data' => $resultsArray
            // ]);
            // Debugging (optional)
    
            // return response()->json([
            //     'status' => 'success',
            //     'data' => iterator_to_array($results)
            // ]);

            // Dynamically determine headings
            // Dynamically determine headings
            $headings = [];
            if ($resultsCollection->isNotEmpty()) {
                $headings = array_keys((array) $resultsCollection->first()); // Extract field names
            }

            $newheader = true;
            while($newheader == true){
                $newheader = false;
                // Format data for Excel
                $formattedData = $resultsCollection->map(function ($row) use ($headings, &$newheader) {
                    $formattedRow = [];

                    foreach ($headings as $heading) {
                        // dd($row);
                        $value = $row[$heading] ?? '';
                        // Convert BSONArray (extract values properly)
                        if ($value instanceof \MongoDB\Model\BSONArray) {
                            // Debugging: Check the structure of the BSONArray
                            // dd($value);
                        
                            // If the first item is a BSONDocument, assume it's an array of objects (key-value pairs)
                            if (isset($value[0]) && $value[0] instanceof \MongoDB\Model\BSONDocument) {
                                // Extract key-value pairs as JSON
                                foreach($value[0] as $key => $val) {
                                    //check if key is exist in header skip it
                                    if(in_array($heading.'_'.$key, $headings)){
                                        continue;
                                    }
                                    
                                    $headings[] = $heading.'_'.$key;
                                    $newheader = true;
                                }
                                if ($newheader) {
                                    return $this->generateReport($request);
                                }
                                $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

                            } else {
                                // Otherwise, it's a simple array of values
                                $value = implode(", ", array_map(fn($item) => (string) $item, (array) $value));
                            }
                        }

                        // Convert BSONDocument (nested object to JSON string)
                        elseif ($value instanceof \MongoDB\Model\BSONDocument) {
                            $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                        }

                        // Convert ObjectId to string
                        elseif ($value instanceof \MongoDB\BSON\ObjectId) {
                            $value = (string) $value;
                        }

                        // Convert BSONDateTime to readable date format
                        elseif ($value instanceof \MongoDB\BSON\UTCDateTime) {
                            $value = $value->toDateTime()->format('Y-m-d H:i:s');
                        }

                        // Handle unexpected objects by converting to JSON
                        elseif (is_object($value)) {
                            $value = json_encode($value);
                        }

                        $formattedRow[] = $value;
                    }

                    return $formattedRow;
                })->toArray();
            }
            

            // Generate file name dynamically
            $fileName = $primaryTable . '_report_' . date('Y-m-d_H-i-s') . '.xlsx';
        // Export to Excel
        return Excel::download(new GeneralExport($formattedData, $headings), $fileName, \Maatwebsite\Excel\Excel::XLSX, [
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        ]);
            // return response()->json(['message' => 'File stored in storage/app/audit_report.xlsx']);

            // return Excel::download(new GeneralExport($formattedData, $headings), $fileName);
    
        // } catch (\Exception $e) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => $e->getMessage()
        //     ], 500);
        // }
    }
    
    /**
     * Convert SQL-style operators to MongoDB operators
     */
    private function convertOperator($operator)
    {
        $operators = [
            '='  => '$eq',
            '!=' => '$ne',
            '>'  => '$gt',
            '>=' => '$gte',
            '<'  => '$lt',
            '<=' => '$lte',
            'in' => '$in',
            'not in' => '$nin'
        ];
    
        return $operators[$operator] ?? '$eq';
    }

    /**
     * Dapatkan detail hubungan berdasarkan model
     */
    private function getJoinDetails($primaryTable, $joinTable)
    {
        $modelNamespace = $this->getModelNamespace($primaryTable);

        if (!class_exists($modelNamespace)) {
            return null;
        }

        $modelInstance = new $modelNamespace;
        foreach ($modelInstance->getRelationships() as $relation) {
            if ($relation['related_model'] === $this->getModelNamespace($joinTable)) {
                return [
                    'table' => $joinTable,
                    'foreignField' => $relation['foreign_key'],
                    'localField' => $relation['relation_name'].'_id',
                    'alias' => $relation['relation_name']
                ];
            }
        }
        return null;
    }
}
