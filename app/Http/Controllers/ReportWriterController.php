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
        $baseNamespace = "App\\Models"; // Base namespace tanpa trailing backslash
        $basePath = app_path('Models'); // Path root untuk model

        // Normalize nama table ke bentuk yang boleh match model
        $singularTableCamelCase = ucfirst(Str::singular(Str::camel($table))); // system_settings -> SystemSettings
        $singularTableUnderscore = ucfirst(Str::singular($table)); // system_settings -> System_settings

        // Dapatkan semua fail PHP dalam `app/Models/`
        $modelFiles = collect(\File::allFiles($basePath))->map(function ($file) use ($basePath, $baseNamespace) {
            // Convert path fail ke namespace yang betul tanpa double backslash
            $relativePath = str_replace([$basePath, '/', '\\', '.php'], ['', '\\', '\\', ''], $file->getPathname());

            return trim($baseNamespace . '\\' . $relativePath, '\\'); // Buang trailing backslash
        });

        // Cari model yang match dengan nama table (case-insensitive)
        $matchedModel = $modelFiles->first(function ($modelClass) use ($singularTableCamelCase, $singularTableUnderscore) {
            return strtolower(class_basename($modelClass)) === strtolower($singularTableCamelCase) ||
                strtolower(class_basename($modelClass)) === strtolower($singularTableUnderscore);
        });

        return $matchedModel ?? null;
    }




}
