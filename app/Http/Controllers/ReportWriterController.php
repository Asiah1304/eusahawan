<?php

namespace App\Http\Controllers;

use App\Models\Event\Event;
use App\Models\System_settings;
use Illuminate\Support\Facades\Gate;

class ReportWriterController extends Controller
{
    public function index()
    {
        if (Gate::check('isSecretariatAndAdmin')) {
            return view('report.report-writer');
        }
    }
}
