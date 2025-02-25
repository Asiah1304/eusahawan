<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
        try {
            // Validate input
            $request->validate([
                'primary_table' => 'required|string',
                'joins' => 'nullable|array',
                'joins.*' => 'string',
                'columns' => 'nullable|array',
                'columns.*' => 'string',
                'filters' => 'nullable|array',
                'filters.*.column' => 'required_with:filters|string',
                'filters.*.operator' => 'required_with:filters|string',
                'filters.*.value' => 'required_with:filters',
                'sort_by' => 'nullable|string',
                'sort_order' => 'nullable|string|in:asc,desc',
                'limit' => 'nullable|integer|min:1|max:1000'
            ]);

            $primaryTable = $request->primary_table;
            $pipeline = [];
            $selectedColumns = $request->columns ?? [];

            // **Handle Joins**
            if ($request->has('joins')) {
                foreach ($request->joins as $joinTable) {
                    $relation = $this->getJoinDetails($primaryTable, $joinTable);
                    if ($relation) {
                        $pipeline[] = [
                            '$lookup' => [
                                'from' => $relation['table'],
                                'localField' => $relation['localField'],
                                'foreignField' => $relation['foreignField'],
                                'as' => $relation['alias']
                            ]
                        ];
                    }
                }
            }

            // **Apply Filters**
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

            // **Apply Sorting**
            if ($request->has('sort_by')) {
                $pipeline[] = [
                    '$sort' => [$request->sort_by => $request->sort_order === 'desc' ? -1 : 1]
                ];
            }

            // **Apply Limit**
            if ($request->has('limit') && !is_null($request->limit)) {
                $pipeline[] = ['$limit' => (int) $request->limit];
            }

            // **Apply Field Selection (`$project`)**
            if (count($selectedColumns) > 0) {
                $projectFields = [];

                foreach ($selectedColumns as $column) {
                    if ($column !== '_id') {
                        $projectFields[$column] = 1;
                    }
                }

                // Pastikan `_id` tidak hilang dalam result
                $projectFields['_id'] = 1;

                $pipeline[] = ['$project' => $projectFields];
            }

            info('MongoDB Aggregation Pipeline:', $pipeline);
            // **Execute the query**
            $results = DB::connection('mongodb')->collection($primaryTable)->raw(function ($collection) use ($pipeline) {
                return $collection->aggregate($pipeline);
            });

            // **Reorder fields based on UI drag-and-drop order**
            $formattedResults = [];
            foreach (iterator_to_array($results) as $row) {
                // Convert object ke array
                $rowArray = json_decode(json_encode($row), true);

                // Susun ikut urutan `selectedColumns`
                $orderedRow = array_map(function ($column) use ($rowArray) {
                    $keys = explode('.', $column); // Pecahkan dot notation
                    $value = $rowArray;

                    foreach ($keys as $key) {
                        if (!isset($value[$key])) {
                            return null; // Kalau tak wujud, return null
                        }
                        $value = $value[$key]; // Ambil nilai dalam array
                    }

                    return $value;
                }, $selectedColumns);

                $formattedResults[] = $orderedRow;
            }

            return response()->json([
                'status' => 'success',
                'data' => $formattedResults
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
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
                info("Found relation: ", $relation);
                return [
                    'table' => $joinTable,
                    'localField' => $relation['foreign_key'],
                    'foreignField' => '_id',
                    'alias' => $relation['relation_name']
                ];
            }
        }
        return null;
    }
}
