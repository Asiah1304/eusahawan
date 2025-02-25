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
        $primaryTable = $request->primary_table;
        info($primaryTable);
        $modelNamespace = $this->getModelNamespace($primaryTable);

        info($modelNamespace);
    }

    private function getModelNamespace($table)
    {
        $baseNamespace = "App\\Models\\"; // Namespace root untuk semua model
        $basePath = app_path('Models'); // Path root untuk model

        // Normalize nama table ke bentuk yang boleh match model
        $singularTableCamelCase = ucfirst(Str::singular(Str::camel($table))); // system_settings -> SystemSettings
        $singularTableUnderscore = ucfirst(Str::singular($table)); // system_settings -> System_settings

        $modelFiles = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($basePath));

        foreach ($modelFiles as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                // Convert path fail ke namespace yang betul
                $relativePath = str_replace([$basePath, '/', '.php'], ['', '\\', ''], $file->getPathname());
                $modelClass = $baseNamespace . $relativePath;

                // Ambil nama class tanpa namespace
                $modelBasename = class_basename($modelClass);

                // Jika model wujud dan match dengan salah satu normalisasi nama table
                if (
                    class_exists($modelClass) &&
                    (strtolower($modelBasename) === strtolower($singularTableCamelCase) ||
                        strtolower($modelBasename) === strtolower($singularTableUnderscore))
                ) {
                    return $modelClass;
                }
            }
        }

        // Jika tak jumpa, fallback ke lokasi default dalam root Models
        $defaultClassCamelCase = $baseNamespace . ucfirst(Str::singular(Str::camel($table)));
        $defaultClassUnderscore = $baseNamespace . ucfirst(Str::singular($table));

        if (class_exists($defaultClassCamelCase)) {
            return $defaultClassCamelCase;
        }

        if (class_exists($defaultClassUnderscore)) {
            return $defaultClassUnderscore;
        }

        return null; // Kalau tak jumpa, return null
    }


}
