<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Helmesvs\Notify\Facades\Notify;
use  App\Models\Document_upload as Upload;


class ReportController extends Controller
{
    //
    public function index(){
        if(Auth::user()->role->name =='admin')
            return "Not yet";
        else
            return view('report.index');
    }

    public function uploadFile(Request $request){

        try{
            $files = $request->file('report_doc');
            $description = $request->report_desc;

            foreach ($files as $index => $file) {
                $desc = ($description[$index]) ? $description[$index] : '-' ;
                Upload::upload_file('report_user',Auth::id(),'private','report',$file,$desc);
            }
            Notify::success("Upload Reports Success.", "Report",["closeButton" => true]);
        }
        catch (Throwable $e) {
            Notify::error("Upload Report Failed.", "Report",["closeButton" => true]);
        }

        return redirect('/reports');
    }

    

}
