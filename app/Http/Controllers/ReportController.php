<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Helmesvs\Notify\Facades\Notify;

class ReportController extends Controller
{
    //
    public function index(){
        if(Auth::user()->role->name =='admin')
            return "Not yet";
        else
            return view('report.index');
    }

}
