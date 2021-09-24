<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

use Helmesvs\Notify\Facades\Notify;

use  App\Models\System_settings;
use  App\Models\User;
use  App\Models\Event\Event;
use  App\Models\Event\Event_status;
use  App\Models\Event\Event_attendees;
use  App\Models\User_roles as Roles;

class PenaziranController extends Controller
{

    public function __construct()
    {
       $this->middleware('auth');
    }


    public function index(){
        return view('report.penaziran.index');
    }


    public function penaziranProcess($id){
        return view('report.penaziran.index-event')->with('id',$id);
    }

    public function listPenaziranProcess($id){
        
        $attandeescollection = collect(Event_attendees::where('event_id',$id)->where('status','approve')->get());

        $attandees = $attandeescollection->map(function($attandee) use ($attandeescollection){
            return [
                'id' => $attandee->_id,
                'name' => ucwords($attandee->participant->details->fullName),
                'nric' => ucwords($attandee->participant->nric),
                'role' => ucwords($attandee->participant->role->name),
                'phone' => $attandee->participant->details->phoneNumber,
                'email' => $attandee->participant->email,            
            ];
        }); 

        return DataTables::of($attandees)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="Penazirans" href="/penazirans/{{$id}}">
        <i class="fa fa-clipboard "></i>
        </a>  
        ')
       ->make(true);
    }
}
