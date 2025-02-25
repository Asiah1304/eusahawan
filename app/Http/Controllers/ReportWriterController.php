<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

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

            if (!class_exists($modelNamespace)) {
                return response()->json(['status' => 'error', 'message' => "Model for $primaryTable not found"], 404);
            }

            $modelInstance = new $modelNamespace;
            $relations = [];

            foreach (get_class_methods($modelInstance) as $method) {
                if (method_exists($modelInstance, $method)) {
                    $reflection = new \ReflectionMethod($modelInstance, $method);
                    if ($reflection->class == get_class($modelInstance) && $reflection->isPublic()) {
                        $returnType = $reflection->invoke($modelInstance);
                        if (
                            $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsTo ||
                            $returnType instanceof \Jenssegers\Mongodb\Relations\HasOne ||
                            $returnType instanceof \Jenssegers\Mongodb\Relations\HasMany
                        ) {

                            $relations[] = [
                                'relation_name' => $method,
                                'table' => $returnType->getRelated()->getTable(),
                                'localField' => $returnType->getForeignKeyName(),
                                'foreignField' => '_id'
                            ];
                        }
                    }
                }
            }

            return response()->json(['relations' => $relations]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    private function getModelNamespace($table)
    {
        $baseNamespace = "App\\Models\\"; // Base folder untuk semua model
        $directories = ['Event', 'Event\\Audit']; // Tambah sub-folder yang ada model

        foreach ($directories as $directory) {
            $modelClass = $baseNamespace . $directory . "\\" . ucfirst($table);
            if (class_exists($modelClass)) {
                return $modelClass;
            }
        }

        // Default jika model tidak dijumpai dalam sub-folder
        return $baseNamespace . ucfirst($table);
    }

}
