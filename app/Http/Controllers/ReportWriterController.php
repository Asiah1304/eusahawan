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
        $collectionName = $request->input('collection');

        // Ambil satu dokumen pertama dalam koleksi
        $firstRecord = DB::connection('mongodb')->collection($collectionName)->first();

        // Pastikan rekod wujud sebelum dapatkan medan
        $fields = $firstRecord ? array_keys($firstRecord) : [];

        return response()->json(['fields' => $fields]);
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

            info(method_exists($modelInstance, 'getRelationships'));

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
}
