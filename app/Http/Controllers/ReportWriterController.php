<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;

class ReportWriterController extends Controller
{
    public function index()
    {
        if (Gate::check('isSecretariatAndAdmin'))

            return view('event.finish-events')
                ->with('events', Event::all())
                ->with('programs', System_settings::where('tableName', 'Program Category')->get());
    }
}
