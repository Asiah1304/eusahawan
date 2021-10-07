<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;
use Helmesvs\Notify\Facades\Notify;


use  App\Models\Event\Event;
use  App\Models\Event\Event_summary;
use  App\Models\Event\Event_attendees;
use  App\Models\Event\Audit\Audit_mark;



use  App\Models\System_settings;
use  App\Models\User_roles as Roles;
use  App\Models\User;

use  App\Models\Document_upload as Upload;

use Carbon\Carbon;


class ReportController extends Controller
{
    //
    public function index(){
        if(Gate::check('isAdmin'))
            return view('event.finish-events');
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

    public function reviewReport($id){
        $event = Event::getEvent($id);
        $event_eloquent = Event::find($id);
        $records = collect([
            "event_duration" => Carbon::parse($event['date_end'])->diffInDays(Carbon::parse($event['date_start'])) + 1,
            "total_participant" => $event_eloquent->attendees->count(),

        ]);
        return view('report.review-report')
        ->with('event',$event)
        ->with('budget',Event_summary::where('event_id',$id)->first())
        ->with('programs',System_settings::where('tableName','Program Category')->get())
        ->with('participants',Roles::whereNotIn('name',['admin'])->get())
        ->with('penazirs',User::where(['isActive' => 1, 'isApproved' => 1, 'registerComplete' => 1])
        ->whereHas('role', function ($q){
            $q->whereIn('name',['teacher','instructor','secretariat','admin']);
        })->get())
        ->with('expenses',System_settings::where('tableName','Budget Expenses Type')->get())
        ->with('reasons',System_settings::where('tableName','Payment Reason')->get())
        ->with('records', $records);
    }

    public function listAttendeesMark($event_id){
        $mark = Audit_mark::where('event_id',$event_id)->get();
        return $mark;
    }

    public function listAttendance($event_id){
        $participants = collect(Event_attendees::where('event_id',$event_id)->get());
        $event = Event::find($event_id);
        $duration = Carbon::parse($event->date_end)->diffInDays(Carbon::parse($event->date_start)) + 1;
        $attendance = $participants->map(function($attendee) use($event_id,$duration) {
            $present= $attendee->attendance->where('event_id',$event_id)->count();

            return [
                
                'name' => $attendee->participant->details->fullName,
                'nric' => $attendee->participant->nric,
                'role' => $attendee->participant->role->name,
                'email' => $attendee->participant->email,
                'phoneNumber' => $attendee->participant->details->phoneNumber,
                'present' => $present,
                'absent' => ($duration - $present), 
            ];
        });
        return DataTables::of($attendance)
        ->escapeColumns([])
        ->addIndexColumn()
        ->make(true);
    }

    

}
