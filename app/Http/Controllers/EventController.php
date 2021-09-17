<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use  App\Models\System_settings;
use  App\Models\User;
use  App\Models\Event\Event;
use  App\Models\Event\Event_status;


use  App\Models\User_roles as Roles;

class EventController extends Controller
{
    public function __construct()
    {
       $this->middleware('auth');
       $this->middleware('can:isAdmin');
    }

    public function index(){
        return view('event.index');
    }

    public function create(){
        return view('event.create')
        ->with('programs',System_settings::where('tableName','Program Category')->get())
        ->with('participants',Roles::whereIn('name',['student','entrepreneur'])->get())
        ->with('penazirs',User::whereHas('role', function ($q){
            $q->whereIn('name',['teacher','instructor','secretariat']);
        })->get())
        ->with('expenses',System_settings::where('tableName','Budget Expenses Type')->get())
        ->with('reasons',System_settings::where('tableName','Payment Reason')->get());

    }

    public function createEvent(Request $request){
        if($request->status) $results = Event::createEvent($request);
        return back()->with('message', 'Event Added!');
    }

    public function draftEvent(){
        $statuscollection = collect(Event_status::where('status','draft')->get());
        $events = $statuscollection->map(function($status) use ($statuscollection){

            return [
                'id' => $status->event_id,
                'name' => ucwords($status->event->name),
                'create_by' => $status->pendingBy->details->fullName,
                'category' => ($status->event->category) ? $status->event->category->name : 'No Category',
                'type' => ($status->event->event_mode) ? $status->event->event_mode : 'No Type',               
            ];
            
        }); 
        

        return DataTables::of($events)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action','
        <a  class="btn btn-labeled btn-primary" type="button" data-toggle="tooltip" data-placement="top" title="View" href="/mye-usahawan/user/{{$id}}">
            <i class="fa fa-eye"></i>
        </a>
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" href="">
            <i class="fa fa-trash"></i>
        </a>   
        ')
        ->make(true);
       
    }
    

    public function pendingEvent(){
        return view('event.pending-event');
    }

    public function listPendingEvent(){
        $users = User::where('isActive',1)
                        ->where('registerComplete',1)->get();

        $usercollection = collect($users);

        $users= $usercollection->map(function($user) use ($usercollection){

            return [
                'id' => $user->_id,
                'fullName' => ucwords($user->details->fullName),
                'nric'=> $user->nric,
                'roles' => ucwords($user->role->name),
                'email' => $user->email,
                'state' => collect($user->details->state)->get('name'),
                'region'=> collect($user->details->region)->get('name'),
            ];
            
        }); 
        return DataTables::of($users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="Approve" href="">
            <i class="fa fa-check"></i>
        </a>  
        <a  class="btn btn-labeled btn-warning" type="button"  data-placement="top" title="Reject"  data-title="Reject"   data-toggle="modal" data-target="#confirm-delete" data-value="{{$fullName}},{{$nric}}" data-href="">
            <i class="fa fa-remove"></i>
        </a>  
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" title="Cancel" data-title="Cancel"  data-toggle="modal" data-target="#confirm-delete" data-value="{{$fullName}},{{$nric}}" data-href="">
            <i class="fa fa-trash"></i>
        </a>
        ')->make(true);
    }









    /*********************REPORT EVENT****************************** */
    public function reportEvent(){
        return view('event.report');
    }

    public function listReportEvent(){
        $users = User::where('isActive',1)
                        ->where('registerComplete',1)->get();

        $usercollection = collect($users);

        $users= $usercollection->map(function($user) use ($usercollection){

            return [
                'id' => $user->_id,
                'fullName' => ucwords($user->details->fullName),
                'nric'=> $user->nric,
                'roles' => ucwords($user->role->name),
                'email' => $user->email,
                'state' => collect($user->details->state)->get('name'),
                'region'=> collect($user->details->region)->get('name'),
            ];
            
        }); 
        return DataTables::of($users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', 
        '<a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="Process" href="/events/create-report">
            <i class="fa fa-edit"></i>
        </a>  
        <a  class="btn btn-labeled btn-success text-white" type="button"  data-placement="top" title="Finished"  data-title="Closed" data-toggle="modal" data-target="#confirm-delete" data-value="{{$fullName}},{{$nric}}" data-href="">
            <i class="fa fa-flag"></i>
        </a>
        ')->make(true);
    }

    public function createReport(){
        return view('event.create-report')
        ->with('programs',System_settings::where('tableName','Program Category')->get())
        ->with('participants',Roles::whereIn('name',['student','entrepreneur'])->get())
        ->with('penazirs',User::whereHas('role', function ($q){
            $q->whereIn('name',['teacher','instructor','secretariat']);
        })->get())
        ->with('expenses',System_settings::where('tableName','Budget Expenses Type')->get());
    }

    public function myEvents(){
        return view('event.my-events');
    }
}
