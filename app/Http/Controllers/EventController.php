<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use Illuminate\Support\Facades\Auth;

use Helmesvs\Notify\Facades\Notify;

use  App\Models\System_settings;
use  App\Models\User;
use  App\Models\Event\Event;
use  App\Models\Event\Event_status;
use  App\Models\Event\Event_attendees;
use  App\Models\Event\Event_summary;
use  App\Models\Event\Event_participant;

use App\Models\Event\Event_QrLink;
use App\Models\Event\Event_attendance as Attendance;
use App\Models\Event\Audit\Auditor_event as Penazir;
use App\Models\Event\Audit\Audit_mark;


use  App\Models\User_roles as Roles;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PDF;

set_time_limit(6000);
// use QRCode;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (in_array(Auth::user()->role->name, ['admin', 'secretariat']))
            return view('event.index');

        $string_todayDate = Carbon::now()->toDateString();
        $todayDate = Carbon::parse($string_todayDate);

        $statuscollection = collect(Event_status::where('status', 'approve')->whereHas('event', function ($q) use ($todayDate) {
            return $q->where('register_before', '>=', $todayDate);
        })->orderBy('created_at', 'DESC')->get());

        if (in_array(Auth::user()->role->name, ["teacher"])) {
            $roles_user = Auth::user()->roles_id;
            $users = Auth::user()->institution->users;
            $events = $statuscollection->map(function ($status) use ($roles_user) {
                $total_attendees = Event_attendees::where([
                    'event_id' => $status->event_id,
                    'status' => 'approve'
                ])->count();
                $participants_roles = collect(Event_participant::where('event_id', $status->event_id)->get())->map(function ($role_participant) {
                    return $role_participant->roles_id;
                })->toArray();
                $users = Auth::user()->institution->users->whereIn('roles_id', $participants_roles);
                $student = Roles::where('name', "student")->first()->_id;
                $participated = Event_attendees::where(['user_id' => Auth::user()->_id, 'event_id' => $status->event_id])->first();
                if (in_array($roles_user, $participants_roles) || in_array($student, $participants_roles))
                    return [
                        'id' => $status->event_id,
                        'name' => strtoupper($status->event->name),
                        'create_by' => strtoupper($status->pendingBy->details->fullName),
                        'start_date' => $status->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                        'end_date' => $status->event->date_end->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                        'category' => ($status->event->category) ? $status->event->category->name : 'Tiada Kategori',
                        'type' => ($status->event->event_mode) ? strtoupper($status->event->event_mode) : 'Tiada Jenis',
                        'location'  => $status->event->location,
                        'banner'  => $status->event->bannerImg,
                        'logo'  => $status->event->logo,
                        'fee'  => $status->event->fee,
                        'seats'  => ($status->event->seats == -1) ? "Tiada Terhad" : (int) $status->event->seats - $total_attendees,
                        'users' => ($users) ? $users : [],
                        'participated' => !empty($participated) ? "Sudah Berdaftar" : "Daftar"
                    ];
            })->filter();
        } else {
            $users = [];
            $roles_user = Auth::user()->roles_id;
            $events = $statuscollection->map(function ($status) use ($roles_user) {
                $total_attendees = Event_attendees::where([
                    'event_id' => $status->event_id,
                    'status' => 'approve'
                ])->count();
                $users = [];
                $participants_roles = collect(Event_participant::where('event_id', $status->event_id)->get())->map(function ($role_participant) {
                    return $role_participant->roles_id;
                })->toArray();
                $participated = Event_attendees::where(['user_id' => Auth::user()->_id, 'event_id' => $status->event_id])->first();
                if (in_array($roles_user, $participants_roles))
                    return [
                        'id' => $status->event_id,
                        'name' => strtoupper($status->event->name),
                        'create_by' => strtoupper($status->pendingBy->details->fullName),
                        'start_date' => $status->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                        'end_date' => $status->event->date_end->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                        'category' => ($status->event->category) ? $status->event->category->name : 'Tiada Kategori',
                        'type' => ($status->event->event_mode) ? strtoupper($status->event->event_mode) : 'Tiada Jenis',
                        'location'  => $status->event->location,
                        'banner'  => $status->event->bannerImg,
                        'logo'  => $status->event->logo,
                        'fee'  => $status->event->fee,
                        'seats'  => ($status->event->seats == -1) ? "Tiada Terhad" : (int) $status->event->seats - $total_attendees,
                        'users' => ($users) ? $users : [],
                        'participated' => !empty($participated) ? "Sudah Berdaftar" : "Daftar"
                    ];
            })->filter();
        }
        return view('event.all-events')
            ->with('events', $events)->with('users', $users);
    }

    public function create()
    {

        return view('event.create')
            ->with('event', collect([]))
            ->with('programs', System_settings::where('tableName', 'Program Category')->get())
            ->with('participants', Roles::whereNotIn('name', ['admin', 'secreteriat'])->get())
            ->with('penazirs', User::where(['isActive' => 1, 'isApproved' => 1, 'registerComplete' => 1])
                ->whereHas('role', function ($q) {
                    $q->whereIn('name', ['teacher', 'instructor', 'secretariat', 'admin']);
                })
                ->get())
            ->with('expenses', System_settings::where('tableName', 'Budget Expenses Type')->get())
            ->with('reasons', System_settings::where('tableName', 'Payment Reason')->get());
    }

    public function updateEvent($event_id)
    {
        $event = Event::getEvent($event_id);

        return view('event.create')
            ->with('event', collect($event))
            ->with('programs', System_settings::where('tableName', 'Program Category')->get())
            ->with('participants', Roles::whereNotIn('name', ['admin'])->get())
            ->with('penazirs', User::where(['isActive' => 1, 'isApproved' => 1, 'registerComplete' => 1])
                ->whereHas('role', function ($q) {
                    $q->whereIn('name', ['admin', 'secretariat']);
                })->get())
            ->with('expenses', System_settings::where('tableName', 'Budget Expenses Type')->get())
            ->with('reasons', System_settings::where('tableName', 'Payment Reason')->get());
    }

    public function viewEvent($event_id)
    {
        $event = Event::getEvent($event_id);

        return view('event.detail')
            ->with('event', collect($event))
            ->with('programs', System_settings::where('tableName', 'Program Category')->get())
            ->with('participants', Roles::whereNotIn('name', ['admin'])->get())
            ->with('penazirs', User::where(['isActive' => 1, 'isApproved' => 1, 'registerComplete' => 1])
                ->whereHas('role', function ($q) {
                    $q->whereIn('name', ['teacher', 'instructor', 'secretariat', 'admin']);
                })->get())
            ->with('expenses', System_settings::where('tableName', 'Budget Expenses Type')->get())
            ->with('reasons', System_settings::where('tableName', 'Payment Reason')->get());
    }

    public function createEvent(Request $request)
    {
        if ($request->status) $results = Event::createEvent($request);
        Notify::success("PROGRAM BERJAYA DITAMBAH!", "TAMBAH PROGRAM", ["closeButton" => true]);
        return redirect('/events');
    }

    public function draftEvent()
    {
        $statuscollection = collect(Event_status::where('status', 'draft')->orderBy('created_at', 'DESC')->get());
        $events = $statuscollection->map(function ($status) use ($statuscollection) {

            return [
                'id' => $status->event->_id,
                'name' => strtoupper($status->event->name),
                'create_by' => $status->pendingBy->details->fullName,
                'category' => ($status->event->category) ? $status->event->category->name : 'No Category',
                'type' => ($status->event->event_mode) ? $status->event->event_mode : 'No Type',
            ];
        });


        return DataTables::of($events)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="KEMASKINI" href="events/update-events/{{$id}}">
            <i class="fa fa-edit"></i>
        </a>
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" title="BUANG" href="events/delete-event/{{$id}}">
            <i class="fa fa-trash"></i>
        </a>   
        ')
            ->make(true);
    }

    public function pendingEvent()
    {
        $statuscollection = collect(Event_status::where('status', 'pending')->orderBy('created_at', 'DESC')->get());
        $events = $statuscollection->map(function ($status) use ($statuscollection) {

            return [
                'id' => $status->event_id,
                'name' => strtoupper($status->event->name),
                'create_by' => strtoupper($status->pendingBy?->details?->fullName ?? 'UNKNOWN'),
                'category' => ($status->event->category) ? $status->event->category->name : 'No Category',
                'type' => ($status->event->event_mode) ? strtoupper($status->event->event_mode) : 'No Type',
                'start_date' => $status->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                'end_date' => $status->event->date_end->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                'fee' => ($status->event->fee) > 0 ? 'RM ' . number_format($status->event->fee, 2) : 'Free',
                'anugerah' => ($status->event->isAward) > 0 ? 'Yes' : 'No',
                'location'  => $status->event->location,
            ];
        });
        return DataTables::of($events)
            ->escapeColumns([])
            ->addIndexColumn()
            ->editColumn(
                'name',
                '<a href="/events/update-events/{{$id}}">{{$name}}</a>  '
            )
            ->addColumn('action', '
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/events/event-action/approve/{{$id}}">
            <i class="fa fa-check"></i>
        </a>  
        <a  class="btn btn-labeled btn-warning" type="button"  data-placement="top" title="TOLAK" href="/events/event-action/reject/{{$id}}">
            <i class="fa fa-close"></i>
        </a>  
        ')->make(true);
    }

    public function approveEvent()
    {
        $statuscollection = collect(Event_status::where('status', 'approve')->orderBy('created_at', 'DESC')->get());
        $events = $statuscollection->map(function ($status) use ($statuscollection) {

            return [
                'id' => $status->event_id,
                'name' => strtoupper($status->event->name),
                'create_by' => strtoupper($status->pendingBy->details->fullName),
                'approve_by' => strtoupper($status->approveBy->details->fullName),
                'start_date' => $status->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                'end_date' => $status->event->date_end->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                'category' => ($status->event->category) ? $status->event->category->name : 'No Category',
                'type' => ($status->event->event_mode) ? strtoupper($status->event->event_mode) : 'No Type',
                'location'  => $status->event->location,
            ];
        });
        return DataTables::of($events)
            ->escapeColumns([])
            ->addIndexColumn()
            ->editColumn(
                'name',
                '<a href="/events/update-events/{{$id}}">{{$name}}</a>  '
            )
            ->addColumn('action', '
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="BATAL"  href="/events/event-action/pending_cancel/{{$id}}">
            <i class="fa fa-ban"></i>
        </a>    
        ')
            ->make(true);
    }

    public function pendingRejectEvent()
    {
        $statuscollection = collect(Event_status::whereIn('status', ['pending_reject', 'pending_cancel'])->orderBy('created_at', 'DESC')->get());
        $events = $statuscollection->map(function ($status) use ($statuscollection) {
            return [
                'id' => $status->event_id,
                'name' => strtoupper($status->event->name),
                'fee' => ($status->event->fee) > 0 ? 'RM ' . number_format($status->event->fee, 2) : 'Free',
                'create_by' => strtoupper($status->pendingBy->details->fullName),
                'reject_by' => ($status->rejectBy) ? strtoupper($status->rejectBy->details->fullName) : strtoupper($status->pendingCancelBy->details->fullName),
                'category' => ($status->event->category) ? $status->event->category->name : 'No Category',
                'type' => ($status->event->event_mode) ? strtoupper($status->event->event_mode) : 'No Type',
                'status' => strtoupper($status->status),
                'location'  => $status->event->location,
            ];
        });
        return DataTables::of($events)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/events/event-action/cancel/{{$id}}">
            <i class="fa fa-check"></i>
        </a>  
        <a  class="btn btn-labeled btn-warning" type="button"  data-placement="top" title="TOLAK" href="/events/event-action/approve/{{$id}}">
            <i class="fa fa-close"></i>
        </a>  
        ')
            ->make(true);
    }
    public function rejectEvent()
    {
        $statuscollection = collect(Event_status::whereIn('status', ['reject', 'cancel'])->orderBy('created_at', 'DESC')->get());
        $events = $statuscollection->map(function ($status) use ($statuscollection) {
            return [
                'id' => $status->event_id,
                'name' => strtoupper($status->event->name),
                'fee' => ($status->event->fee) > 0 ? 'RM ' . number_format($status->event->fee, 2) : 'Free',
                'create_by' => strtoupper($status->pendingBy->details->fullName),
                'reject_by' => ($status->rejectBy) ? strtoupper($status->rejectBy->details->fullName) : strtoupper($status->cancelBy->details->fullName),
                'category' => ($status->event->category) ? $status->event->category->name : 'No Category',
                'type' => ($status->event->event_mode) ? strtoupper($status->event->event_mode) : 'No Type',
                'status' => strtoupper($status->status),
                'location'  => $status->event->location,
            ];
        });
        return DataTables::of($events)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @if($status == "REJECT")
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="KEMASKINI" href="events/update-events/{{$id}}">
            <i class="fa fa-edit"></i>
        </a> 
        @else
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" title="BUANG" href="events/delete-event/{{$id}}">
            <i class="fa fa-trash"></i>
        </a>
        @endif
        ')
            ->make(true);
    }

    public function eventAction($action, $event_id)
    {
        if (!in_array($action, ['approve', 'reject', 'finish', 'pending_cancel', 'cancel', 'forceClose'])) {
            Notify::error("TINDAKAN TIDAK DAPAT DIKENALPASTI.", "GAGAL", ["closeButton" => true]);
            return back()->withErrors('TINDAKAN TIDAK DAPAT DIKENALPASTI.');
        }
        if ($action == 'forceClose') {
            Event_status::where('event_id', $event_id)->update([$action . '_by' => Auth::id(), 'force' => 'true', 'force_date' => Carbon::now()->toDateTimeString()]);

            Notify::success("PROGRAM BERJAYA DIKEMASKINI!", strtoupper($action), ["closeButton" => true]);
            return redirect('/events/closed-events');
        } else {
            Event_status::where('event_id', $event_id)->update([$action . '_by' => Auth::id(), 'status' => $action]);
        }

        Notify::success("PROGRAM BERJAYA DIKEMASKINI!", strtoupper($action), ["closeButton" => true]);
        return redirect('/events');
    }

    public function deleteEvent($event_id)
    {
        $status = Event::deleteEvent($event_id);
        if ($status) {
            Notify::success("PROGRAM BERJAYA DIPADAM!", "PADAM", ["closeButton" => true]);
            return back();
        } else {
            Notify::error("PROGRAM TIDAK DIJUMPAI.", "GAGAL", ["closeButton" => true]);
            return back()->withErrors("TINDAKAN TIDAK SAH.");
        }
    }
    /*********************FINISHED EVENT****************************** */
    public function listFinishedEvent()
    {
        $string_todayDate = Carbon::now()->toDateString();
        $todayDate = Carbon::parse($string_todayDate);

        $statuscollection = collect(Event_status::where('status', 'finish')
            ->get());


        $events = $statuscollection->map(function ($status) use ($statuscollection) {
            return [
                'id' => $status->event_id,
                'name' => strtoupper($status->event->name),
                'anugerah' => ($status->event->isAward) ? 'Yes' : 'No',
                'create_by' => strtoupper($status->pendingBy->details->fullName),
                'approve_by' => strtoupper($status->approveBy->details->fullName),
                'year' => $status->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('Y'),
                'start_date' => $status->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                'end_date' => $status->event->date_end->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                'category' => ($status->event->category) ? $status->event->category->name : 'No Category',
                'type' => ($status->event->event_mode) ? strtoupper($status->event->event_mode) : 'No Type',
                'location'  => $status->event->location,
                'registrants' => $status->event->participants->count(),
                'attendees' => $status->event->attendees->count(),
                'expenses' => $status->event->expenses->sum('expenses'),
            ];
        });

        return DataTables::of($events)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn(
                'action',
            '<a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT LAPORAN PROGRAM" href="/reports/event-report/event-details/{{$id}}">
            <i class="fa fa-clipboard"></i>
        </a>
        <a class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="LAPORAN PENUH PROGRAM" href="/reports/full-report/{{$id}}" target="_blank">
                <i class="fa fa-file-pdf-o"></i>
            </a>  
        '
            )->make(true);
    }

    /*********************CLOSED EVENT****************************** */
    public function closedEvent()
    {

        return view('event.closed-events');
    }

    public function listClosedEvent()
    {
        // Get today's date in string format, then parse it for comparison.
        $todayDate = Carbon::now()->startOfDay();

        // Fetch event statuses with either a 'force' status of true, or an approved status with an end date before today
        // Exclude any status with 'finish'.
        $statusCollection = Event_status::where('force', 'true')
            ->orWhere(function ($query) use ($todayDate) {
                $query->where('status', 'approve')
                    ->whereHas('event', function ($q) use ($todayDate) {
                        $q->where('date_end', '<', $todayDate);
                    });
            })
            ->where('status', '!=', 'finish')
            ->get();

        // Transform each status into an array with event details.
        $events = $statusCollection->map(function ($status) {
            return [
                'id' => $status->event_id,
                'name' => strtoupper($status->event->name),
                'anugerah' => $status->event->isAward ? 'Yes' : 'No',
                'create_by' => strtoupper($status->pendingBy->details->fullName),
                'approve_by' => strtoupper($status->approveBy->details->fullName),
                'start_date' => $status->event->date_start->format('d/m/Y'),
                'end_date' => $status->event->date_end->format('d/m/Y'),
                'category' => $status->event->category ? $status->event->category->name : 'No Category',
                'type' => $status->event->event_mode ? strtoupper($status->event->event_mode) : 'No Type',
                'location'  => $status->event->location,
            ];
        });

        // Use DataTables to format and provide the events data.
        return DataTables::of($events)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return '<a class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="CIPTA LAPORAN" href="/events/create-report/' . $row['id'] . '">
                        <i class="fa fa-clipboard"></i>
                    </a>';
            })
            ->make(true);
    }


    public function createReport($id)
    {
        $event = Event::getEvent($id);
        $status = $this->PenaziranIsComplete($id);

        return view('event.create-report')
            ->with('event', $event)
            ->with('programs', System_settings::where('tableName', 'Program Category')->get())
            ->with('participants', Roles::whereNotIn('name', ['admin'])->get())
            ->with('penazirs', User::where(['isActive' => 1, 'isApproved' => 1, 'registerComplete' => 1])
                ->whereHas('role', function ($q) {
                    $q->whereIn('name', ['teacher', 'instructor', 'secretariat', 'admin']);
                })->get())
            ->with('expenses', System_settings::where('tableName', 'Budget Expenses Type')->get())
            ->with('reasons', System_settings::where('tableName', 'Payment Reason')->get())
            ->with('status_penaziran', $status);
    }

    private function PenaziranIsComplete($id)
    {
        $penazirs = Penazir::where('event_id', $id)->get();
        $attendees_count = Event_attendees::where('event_id', $id)->where('status', 'approve')->count();
        if ($attendees_count == 0) return true;
        foreach ($penazirs as $penazir) {
            $completed_task = Audit_mark::where([
                'event_id' => $penazir->event_id,
                'auditor_id' => $penazir->user->_id,
                'status' => 'complete'
            ])->count();
            if (($attendees_count - $completed_task) > 0) return false;
        }
        return true;
    }

    public function listPenazirProgress($id)
    {

        $penazircollection = collect(Penazir::where('event_id', $id)->get());

        $attendees_count = Event_attendees::where('event_id', $id)->where('status', 'approve')->count();

        $penazirs = $penazircollection->map(function ($penazir) use ($penazircollection, $attendees_count) {
            $completed_task = Audit_mark::where([
                'event_id' => $penazir->event_id,
                'auditor_id' => $penazir->user->_id,
                'status' => 'complete'
            ])->count();
            return [
                'id' => $penazir->user->_id,
                'name' => strtoupper($penazir->user->details->fullName),
                'nric' => strtoupper($penazir->user->nric),
                'role' => strtoupper($penazir->user->role->name),
                'phone' => $penazir->user->details->phoneNumber,
                'email' => $penazir->user->email,
                'status' => ($attendees_count == $completed_task) ? 'completed' : 'incomplete',
                'incomplete_count' => $attendees_count - $completed_task,

            ];
        });
        return DataTables::of($penazirs)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('badge', '
        <h5>
            @if($status == "completed")
                <span class = "badge  badge-success">Completed</h3>
            @else
                <span class = "badge  badge-danger">Incomplete</h3>
                <label class="text-danger">{{$incomplete_count}} remaining</label>
            @endif
        </h5>
        ')
            ->addColumn('action', '
        @if($status == "incomplete")
            <a  class="btn btn-labeled btn-success text-white" type="button"  data-placement="top" data-title="LANTIK" data-toggle="modal" data-target="#assign-penazir"  data-value="{{$name}}" data-href="/events/change-penazir/{{$id}}">
                <i class="fa fa-user"></i>
            </a> 
        @else
            <span class = "badge  badge-info">Not Available</h3>
        @endif 
        ')
            ->make(true);
    }
    public function changePenazir(Request $request, $auditor_id)
    {
        Penazir::where([
            'event_id' => $request->event_id,
            'user_id' => $auditor_id
        ])
            ->update(['user_id' => $request->change_penazir_id]);

        $results = Audit_mark::where([
            'event_id' => $request->event_id,
            'auditor_id' => $auditor_id
        ])
            ->update(['user_id' => $request->change_penazir_id]);



        Notify::success("PENAZIR PROGRAM BERJAYA DITUKAR!", "PROGRAM", ["closeButton" => true]);

        return back();
    }

    public function myEvents()
    {
        $eventcollection = collect(Event_attendees::where(['user_id' => Auth::id(), 'status' => 'approve'])->orderBy('created_at', 'DESC')->get());
        $events = $eventcollection->map(function ($attendees) use ($eventcollection) {
            return [
                'id' => $attendees->event_id,
                'name' => strtoupper($attendees->event->name),
                'start_date' => $attendees->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y '),
                'end_date' => $attendees->event->date_end->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y '),
                'category' => ($attendees->event->category) ? $attendees->event->category->name : 'Tiada Kategori',
                'type' => ($attendees->event->event_mode) ? strtoupper($attendees->event->event_mode) : 'Tiada Jenis',
                'location'  => $attendees->event->location,
                'banner'  => $attendees->event->bannerImg,
                'logo'  => $attendees->event->logo,
                'fee'  => $attendees->event->fee,
                'seats'  => ($attendees->event->seats == -1) ? "Tiada Terhad" : $attendees->event->seats,
            ];
        });
        return view('event.my-events')
            ->with('events', $events);
    }

    public function registrations()
    {
        return view('event.registrations');
    }

    public function registerEvent($event_id, $user_id, Request $request)
    {
       // var_dump('masuk sini');die;
        // Add code to handle the receipt file
        if ($request->hasFile('paymentreceipt')) {
            $receiptFile = $request->file('paymentreceipt');
            $receiptFileName = $user_id . '_' . time() . '.' . $receiptFile->getClientOriginalExtension();
            $receiptPath = $receiptFile->storeAs('public/' . $event_id . '/' . $user_id, $receiptFileName);
        }

        $participated = Event_attendees::where(['user_id' => $user_id, 'event_id' => $event_id])->first();
        if ($participated) Notify::error("PENGGUNA TELAH ADA DALAM SENARAI BERDAFTAR", "PENDAFTARAN", ["closeButton" => true]);
        else {
            $registered = Event_attendees::create(['event_id' => $event_id, "user_id" => $user_id, 'isPresent' => 0, 'status' => 'pending', 'receipt_file' => isset($receiptPath) ? $receiptPath : null]);
            if ($registered) Notify::success("PROGRAM BERJAYA DIDAFTARKAN!", "PENDAFTARAN", ["closeButton" => true]);
            else  Notify::error("GAGAL MENDAFTAR. SILA HUBUNGI PENTADBIR.", "PENDAFTARAN", ["closeButton" => true]);
        }

        return back();
    }

    public function registerEventUsers($event_id, Request $request)
    {
        //var_dump('masyk sinu');die;
        $user_id = $request->input('user_id');

        foreach ($user_id as $user) {
            // Fetch the user's details for validation
            $userDetails = User::where('_id', $user)
                ->where('isActive', 1)
                ->where('registerComplete', 1)
                ->where('isApproved', 1)
                ->first();

            if (!$userDetails) {
                Notify::error("AKAUN PENGGUNA TIDAK LENGKAP / TIDAK AKTIF.", "PENDAFTARAN GAGAL", ["closeButton" => true]);
                continue; // Skip to the next user if the user is not eligible
            }

            // Handle the receipt file
            if ($request->hasFile('paymentreceipt')) {
                $receiptFile = $request->file('paymentreceipt');
                $receiptFileName = $user . '_' . time() . '.' . $receiptFile->getClientOriginalExtension();
                $receiptPath = $receiptFile->storeAs('public/' . $event_id . '/' . $user, $receiptFileName);
            }

            // Check if the user is already registered
            $participated = Event_attendees::where(['user_id' => $user, 'event_id' => $event_id])->first();
            if ($participated) {
                Notify::error("PENGGUNA BERADA DALAM SENARAI PENDAFTARAN.", "BERDAFTAR", ["closeButton" => true]);
            } else {
                // Register the user
                $registered = Event_attendees::create([
                    'event_id' => $event_id,
                    'user_id' => $user,
                    'isPresent' => 0,
                    'status' => 'pending',
                    'receipt_file' => isset($receiptPath) ? $receiptPath : null,
                ]);

                if ($registered) {
                    Notify::success("PROGRAM BERJAYA DIDAFTARKAN!", "PENDAFTARAN", ["closeButton" => true]);
                } else {
                    Notify::error("GAGAL MENDAFTAR. SILA HUBUNGI PENTADBIR.", "PENDAFTARAN", ["closeButton" => true]);
                }
            }
        }

        return back();
    }

    /*********************Registering Event Approval **********************/

   /* public function approvalAttendees($action)
    {
        if (!in_array($action, ['pending', 'approve', 'reject'])) {
            Notify::error("TINDAKAN TIDAK SAH.", "GAGAL", ["closeButton" => true]);
            return back()->withErrors('TINDAKAN TIDAK SAH.');
        }

        $attendeescollection = collect(Event_attendees::where(['status' => $action])->get());
        $pending = $attendeescollection->map(function ($attendees) use ($attendeescollection) {
            $data = array();
            if (in_array($attendees->participant->role->name, array('student', 'teacher', 'instructor', 'entrepreneur', 'secretariat'), true)) {
                $data['institution'] = ($attendees->participant->institution) ? $attendees->participant->institution->name : 'Not Assigned';
                if (in_array($attendees->participant->role->name, array('student', 'teacher'), true)) {
                    $data['company'] = "N/A";
                } else {
                    $data['company'] = ($attendees->participant->company) ? $attendees->participant->company->name : 'N/A';
                }
            }
            // else if (in_array($attendees->participant->role->name, array('student','teacher','instructor','entrepreneur','secretariat'),true)){
            //     $data['company'] = ($attendees->participant->company) ? $attendees->participant->company->name :'No Company Name' ;

            // }

            if (isset($attendees->participant->details->phoneNumber) && !empty($attendees->participant->details->phoneNumber)) {
                $phone = $attendees->participant->details->phoneNumber;
            } elseif (isset($attendees->participant->phoneNumber) && !empty($attendees->participant->phoneNumber)) {
                $phone = $attendees->participant->phoneNumber;
            } else {
                $phone = "N/A";
            }

            $data = array_merge(
                $data,

                [
                    'id' => $attendees->_id,
                    'event' => strtoupper($attendees->event->name),
                    'status' => $attendees->status,
                    'name' => strtoupper($attendees->participant->details->fullName),
                    'nric' => $attendees->participant->nric,
                    'role' => strtoupper($attendees->participant->role->name),
                    'phone' => $phone,
                    'email' => ($attendees->participant->email) ? $attendees->participant->email : "N/A",
                ]
            );
            return $data;
        });

        return DataTables::of($pending)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @if($status == "pending")
        <a  class="btn btn-labeled btn-primary btn-group-sm" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT RESIT" href="/events/download-receipt/{{$id}}">
            <i class="fa fa-xs fa-book" style="color:white"></i>
        </a>  
        <a  class="btn btn-labeled btn-success btn-group-sm" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/events/register-action/approve/{{$id}}">
            <i class="fa fa-xs fa-check" style="color:white"></i>
        </a>  

        <a  class="btn btn-labeled btn-warning btn-group-sm" type="button"  data-placement="top" title="TOLAK" href="/events/register-action/reject/{{$id}}">
            <i class="fa fa-xs fa-close" style="color:white"></i>
        </a>
        @endif
        ')
            ->addColumn('select', '
        @if($status == "pending")
        <input type="checkbox" class="input1" name="user_id[]" value={{ $id }}>
        @endif
        ')->make(true);
    }*/
    public function approvalAttendees($action)
    {   
        if (!in_array($action, ['pending', 'approve', 'reject'])) {
            Notify::error("TINDAKAN TIDAK SAH.", "GAGAL", ["closeButton" => true]);
            return back()->withErrors('TINDAKAN TIDAK SAH.');
        }

        // Load attendees
        $attendeescollection = collect(
            Event_attendees::where(['status' => $action])->get()
        );

        // Transform data safely
        $pending = $attendeescollection->map(function ($attendees) {

            $data = [];

            $data['institution'] = 'Not Assigned';
            $data['company']     = 'N/A';


            // Safe participant
            $participant = $attendees->participant ?? null;

            // Safe role
            $roleName = $participant->role->name ?? null;

            // Institution / Company rules
            if (in_array($roleName, ['student','teacher','instructor','entrepreneur','secretariat'], true)) {

                // Institution
                $data['institution'] = $participant->institution->name ?? 'Not Assigned';

                // Company
                if (in_array($roleName, ['student','teacher'], true)) {
                    $data['company'] = "N/A";
                } else {
                    $data['company'] = $participant->company->name ?? 'N/A';
                }
            }

            // Phone number
            if (!empty($participant->details->phoneNumber ?? null)) {
                $phone = $participant->details->phoneNumber;
            } elseif (!empty($participant->phoneNumber ?? null)) {
                $phone = $participant->phoneNumber;
            } else {
                $phone = "N/A";
            }

            // Merge final safe data
            $data = array_merge($data, [
                'id'     => $attendees->_id,
                'event'  => strtoupper($attendees->event->name ?? 'UNKNOWN EVENT'),
                'status' => $attendees->status ?? 'unknown',
                'name'   => strtoupper($participant->details->fullName ?? 'UNKNOWN USER'),
                'nric'   => $participant->nric ?? 'N/A',
                'role'   => strtoupper($roleName ?? 'N/A'),
                'phone'  => $phone,
                'email'  => $participant->email ?? 'N/A',
            ]);

            return $data;
        });

        // Output to DataTables
        return DataTables::of($pending)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
                @if($status == "pending")
                    <a class="btn btn-labeled btn-primary btn-group-sm"
                        data-toggle="tooltip" title="LIHAT RESIT"
                        href="/events/download-receipt/{{$id}}">
                        <i class="fa fa-xs fa-book" style="color:white"></i>
                    </a>

                    <a class="btn btn-labeled btn-success btn-group-sm"
                        data-toggle="tooltip" title="LULUS"
                        href="/events/register-action/approve/{{$id}}">
                        <i class="fa fa-xs fa-check" style="color:white"></i>
                    </a>

                    <a class="btn btn-labeled btn-warning btn-group-sm"
                        title="TOLAK"
                        href="/events/register-action/reject/{{$id}}">
                        <i class="fa fa-xs fa-close" style="color:white"></i>
                    </a>
                @endif
            ')
            ->addColumn('select', '
                @if($status == "pending")
                <input type="checkbox" class="input1" name="user_id[]" value={{ $id }}>
                @endif
            ')
            ->make(true);
    }


    public function registerAction($action, $attendees_id)
    {
        if (!in_array($action, ['approve', 'reject'])) {
            Notify::error("TINDAKAN TIDAK SAH.", "GAGAL", ["closeButton" => true]);
            return back()->withErrors('TINDAKAN TIDAK SAH.');
        }

        if ($action == 'approve') {
            $event_id = Event_attendees::find($attendees_id)->event_id;
            $seats = Event::find($event_id)->seats;
            // Check if seats are unlimited
            if ($seats != -1) {
                $taken = Event_attendees::where([
                    'event_id' => $event_id,
                    'status' => 'approve'
                ])->count();
                $left = $seats - $taken;

                if ($left <= 0) {
                    Notify::error("TIADA KEKOSONGAN PENDAFTARAN.", "GAGAL", ["closeButton" => true]);
                    return back()->withErrors('TIADA KEKOSONGAN PENDAFTARAN.');
                }
            }
        }

        Event_attendees::find($attendees_id)->update(['status' => $action]);
        Notify::success("KEHADIRAN BERJAYA DIKEMASKINI!", strtoupper($action), ["closeButton" => true]);
        return back();
    }



    public function registerActionPost($action, Request $request)
    {
        if (!in_array($action, ['approve', 'reject'])) {
            Notify::error("TINDAKAN TIDAK SAH.", "GAGAL", ["closeButton" => true]);
            return back()->withErrors('TINDAKAN TIDAK SAH.');
        }

        $attendees_ids = $request->input('user_id');

        if ($attendees_ids) {
            foreach ($attendees_ids as $attendees_id) {
                if ($action == 'approve') {
                    $event_id = Event_attendees::find($attendees_id)->event_id;
                    $seats = Event::find($event_id)->seats;
                    if ($seats != -1) {
                        $taken = Event_attendees::where([
                            'event_id' => $event_id,
                            'status' => 'approve'
                        ])->count();
                        $left = $seats - $taken;
                        if ($left <= 0) {
                            Notify::error("TIADA KEKOSONGAN PENDAFTARAN.", "GAGAL", ["closeButton" => true]);
                            return back()->withErrors('TIADA KEKOSONGAN PENDAFTARAN.');
                        }
                    }
                }

                Event_attendees::find($attendees_id)->update(['status' => $action]);
            }
            Notify::success("KEHADIRAN BERJAYA DIKEMASKINI!", strtoupper($action), ["closeButton" => true]);
            return back();
        } else {
            Notify::error("SILA PILIH PESERTA", "RALAT", ["closeButton" => true]);
            return back();
        }
    }


    /************************Event Attendance ************************* */

    public function ongoingEvent()
    {
        return view('event.ongoing-events');
    }



    public function listOngoingEvent()
    {
        $string_todayDate = Carbon::now()->toDateString();
        $todayDate = Carbon::parse($string_todayDate);

        $statuscollection = collect(Event_status::where('force', 'false')->where('status', 'approve')
            ->whereHas('event', function ($q) use ($todayDate) {
                return $q->where('date_end', '>=', $todayDate)
                    ->orWhere('date_start', '>=', $todayDate)->get();
            })->get());

        $events = $statuscollection->map(function ($status) use ($statuscollection) {

            return [
                'id' => $status->event_id,
                'name' => strtoupper($status->event->name),
                'create_by' => strtoupper($status->pendingBy->details->fullName),
                'approve_by' => strtoupper($status->approveBy->details->fullName),
                'start_date' => $status->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                'end_date' => $status->event->date_end->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y'),
                'category' => ($status->event->category) ? $status->event->category->name : 'No Category',
                'type' => ($status->event->event_mode) ? strtoupper($status->event->event_mode) : 'No Type',
                'location'  => $status->event->location,
            ];
        });


        return DataTables::of($events)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
            <a  class="btn btn-labeled btn-success " type="button" data-toggle="tooltip" data-placement="top" title="PROGRAM SELESAI"  href="/events/event-action/forceClose/{{$id}}">
                <i class="fa fa-check-square-o"></i>
            </a> 
            </br>
            <a  class="btn btn-labeled btn-info mt-1 " type="button" data-toggle="tooltip" data-placement="top" title="CIPTA QR KEHADIRAN"  href="/events/attendance-links/{{$id}}">
                <i class="fa fa-qrcode"></i>
            </a> 
            </br>
            <a  class="btn btn-labeled btn-info mt-1" type="button" data-toggle="tooltip" data-placement="top" title="SENARAI KEHADIRAN"  href="/events/attendance-all-participants/{{$id}}">
                <i class="fa fa-list-ol"></i>
            </a> 
                      
 
        ')
            ->make(true);
    }



    public function attendanceLink($event_id)
    {

        $event = Event::where('_id', $event_id)->firstOrFail();

        return view('event.attendance.index')->with('event', $event);
    }

    public function listAttendanceLink($event_id)
    {
        $todayDate = Carbon::now();
        $linkcollection = Event_QrLink::where('event_id', $event_id)->get();


        $links = $linkcollection->map(function ($link) use ($linkcollection) {

            return [
                'id' => $link->_id,
                'name' => $link->qr_session,
                'link' => url('events/attendance/') . '/' . $link->event_id . '/' . $link->token,
                'status' => ($link->expires_in > Carbon::now()->timezone('Asia/Kuala_Lumpur')) ? 'Active' : 'Expired',
                'created_at' => $link->created_at->format('d/m/Y H:i:s A'),
                'date' => $link->created_at->format('d-m-Y'),
            ];
        });

        return DataTables::of($links)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT KEHADIRAN"  href="/events/attendance-participants/' . $event_id . '/{{$id}}">
            <i class="fa fa-list-ol"></i>
        </a>    
        ')
            ->addColumn('qrcode', '
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT QRCODE"  href="/events/attendance-link/{{$id}}">
            <i class="fa fa-qrcode"></i>
        </a>    
        ')
            ->make(true);
    }

    public function createAttendance($event_id)
    {

        $event = Event::where('_id', $event_id)->firstOrFail();

        if (empty($event)) {
            Notify::error("PROGRAM TIDAK DIJUMPAI! SILA HUBUNGI PENTADBIR.", "KEHADIRAN", ["closeButton" => true]);
            return back();
        } else {

            $end_date =  Carbon::parse($event['date_end'])->format('d/m/Y');
            $today_date = Carbon::now()->timezone('Asia/Kuala_Lumpur')->format('d/m/Y');


            if ($today_date > $end_date) {
                Notify::error("PROGRAM TELAH TAMAT!", "KEHADIRAN", ["closeButton" => true]);
                return back();
            }

            // $qr_link = Event_QrLink::where('event_id',$event_id)->where('expires_in','>',Carbon::now())->first();
            // if(empty($qr_link)){
            $token = Str::random(64);
            $expires_in = Carbon::now()->addHours(12);
            $qr_link = Event_QrLink::create([
                'event_id' => $event_id,
                'token' => $token,
                'expires_in' => $expires_in->toDateTimeString()
            ]);
            // }
            $qr_link['event_name'] = $event->name;

            return view('event.attendance.create')
                ->with('link', $qr_link);
        }
    }

    public function editAttendance($qr_id, Request $request)
    {
        $qr_link = Event_QrLink::where('_id', $qr_id)->firstOrFail();
        $event = Event::where('_id', $qr_link->event_id)->firstOrFail();

        if (empty($event) && empty($qr_link)) {
            Notify::error("PROGRAM TIDAK DIJUMPAI! SILA HUBUNGI PENTADBIR.", "KEHADIRAN", ["closeButton" => true]);
            return back();
        } else {

            $end_date =  Carbon::parse($event['date_end'])->format('d/m/Y');
            $today_date = Carbon::now()->timezone('Asia/Kuala_Lumpur')->format('d/m/Y');


            if ($today_date > $end_date) {
                Notify::error("PROGRAM TELAH TAMAT!", "KEHADIRAN", ["closeButton" => true]);
                return back();
            }

            $qr_link->qr_session = $request->qr_session;
            $qr_link->created_at = DateTime::createFromFormat("d/m/Y H:i A", $request->created_at);
            $qr_link->expires_in = DateTime::createFromFormat("d/m/Y H:i A", $request->expires_in);
            $qr_link->save();

            return view('event.attendance.create')
                ->with('link', $qr_link);
        }
    }

    public function viewAttendanceParticipants($event_id, $qr_id)
    {
        $qr_link = Event_QrLink::where('_id', $qr_id)->firstOrFail();
        $session = $qr_link->qr_session;
        return view('event.attendance.participants-list')->with('qr_id', $qr_id)->with('event_id', $event_id)->with('session', $session);
    }

    public function listAttendanceParticipants($event_id, $qr_id)
    {
        $participants_attend = collect(Attendance::where(['event_id' => $event_id, 'qr_id' => $qr_id])->get());
        $attendees = $participants_attend->map(function ($attendee) use ($participants_attend) {
            return [
                'id' => $attendee->_id,
                'role' => strtoupper($attendee->participant->role->name),
                'name' => strtoupper($attendee->participant->details->fullName),
                'nric' => $attendee->participant->nric,
                'phone' => $attendee->participant->details->phoneNumber,
                'email' => $attendee->participant->email,
                'attend_on' => $attendee->created_at->format('d/m/y H:i:s A'),
                'event' => $attendee->event->name,
                'date' => $attendee->event->date_start->format('d/m/y'),
                'venue'  => $attendee->event->location
            ];
        });

        return DataTables::of($attendees)
            ->escapeColumns([])
            ->addIndexColumn()
            ->make(true);
    }


    public function viewAttendanceAllParticipants($event_id)
    {
        return view('event.attendance.participants-list-all')->with('event_id', $event_id);
    }

    public function listAttendanceAllParticipants($event_id)
    {
        $participants_attend = collect(Attendance::where(['event_id' => $event_id])->get());
        $attendees = $participants_attend->map(function ($attendee) use ($participants_attend) {
            return [
                'id' => $attendee->_id,
                'role' => strtoupper($attendee->participant->role->name),
                'name' => strtoupper($attendee->participant->details->fullName),
                'nric' => $attendee->participant->nric,
                'phone' => $attendee->participant->details->phoneNumber,
                'email' => $attendee->participant->email,
                'attend_on' => $attendee->created_at->format('d/m/y H:i:s A'),
                'event' => $attendee->event->name,
                'date' => $attendee->event->date_start->format('d/m/y'),
                'venue'  => $attendee->event->location,
                'session' => $attendee->qr->qr_session ?? 'N/A'
            ];
        });

        return DataTables::of($attendees)
            ->escapeColumns([])
            ->addIndexColumn()
            ->make(true);
    }

    public function listRegistrants($event_id, $qr_id)
    {
        $registrants = Event_attendees::where('event_id', $event_id)
            ->where('status', 'approve')
            ->get();

        $mappedRegistrants = $registrants->map(function ($registrant) use ($event_id, $qr_id) {
            // Assuming there is a method to check attendance
            $attended = $registrant->eventAttendance($event_id, $qr_id)->exists(); // Or any appropriate logic to determine attendance

            return [
                'id' => $registrant->_id,
                'user_id' => $registrant->participant->_id,
                'name' => strtoupper($registrant->participant->details->fullName),
                'nric' => $registrant->participant->nric,
                'role' => strtoupper($registrant->participant->role->name),
                'phone' => $registrant->participant->details->phoneNumber,
                'email' => $registrant->participant->email,
                'status' => $attended ? 'attended' : 'not attended',
                'qr' => $qr_id,
            ];
        });

        return DataTables::of($mappedRegistrants)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @if($status != "attended")
            <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="HADIR" href="/events/admin-attends/{{$qr}}/{{$user_id}}">
                <i class="fa fa-circle "></i>
            </a>
        @else
            <a  class="btn btn-labeled btn-secondary" type="button" data-toggle="tooltip" data-placement="top" title="TELAH HADIR" href="#" onclick="return false;">
                <i class="fa fa-check-square-o "></i>
            </a>
        @endif
        ')
            ->make(true);
    }


    public function adminAttendance($qr_id, $user_id)
    {
        $qrcode = Event_QrLink::where('_id', $qr_id)
            ->where('expires_in', '>', Carbon::now())
            ->first();

        if (empty($qrcode)) {
            return back()->with('message', Notify::error("KOD QR TELAH TAMAT TEMPOH!", "KEHADIRAN", ["closeButton" => true]));
        }

        $participated = Event_attendees::where([
            'user_id' => $user_id,
            'event_id' => $qrcode->event_id,
            'status' => 'approve'
        ])->first();

        if (empty($participated)) {
            return back()->with('message', Notify::error("PENGGUNA TIDAK MENDAFTAR DAALAM PROGRAM!", "KEHADIRAN", ["closeButton" => true]));
        }

        $attended = Attendance::where([
            'event_id' => $qrcode->event_id,
            'user_id' => $user_id,
            'attend_on' => Carbon::now()->timezone('Asia/Kuala_Lumpur')->toDateString(),
            'qr_id' => $qr_id,
        ])->first();

        if (empty($attended)) {
            Attendance::create([
                'event_id' => $qrcode->event_id,
                'user_id' => $user_id,
                'attend_on' =>  Carbon::now()->timezone('Asia/Kuala_Lumpur')->toDateString(),
                'qr_id' => $qr_id,
            ]);
        }

        return back()->with('message', Notify::success("KEHADIRAN TELAH DIREKODKAN. TERIMA KASIH!", "KEHADIRAN", ["closeButton" => true]));
    }



    public function viewAttendanceLink($qrink_id)
    {
        $qrlink = Event_QrLink::find($qrink_id);
        $qrlink['event_name'] = $qrlink->event->name;
        return view('event.attendance.create')
            ->with('link', $qrlink);
    }

    public function printQRCodeAttendance($event_id)
    {
        $event = Event::where('_id', $event_id)->firstOrFail();

        $qrlink = Event_QrLink::where('event_id', $event_id)->where('expires_in', '>', Carbon::now())->first();

        $invoice = PDF::loadView('event.attendance.print-qrcode-attendance', compact('event', 'qrlink'));
        return $invoice->stream();
    }

    #************************FINISHED EVENT****************************#
    public function finishedEvent(Request $request)
    {

        try {
            $validated = $request->validate([
                'expenses_used.*' => 'required|regex:/^\d+(\.\d{1,2})?$/',
                'overBudget.*' => 'required|regex:/^\d+(\.\d{1,2})?$/',
            ]);

            Event_status::where('event_id', $request->event_id)
                ->update([
                    'status' => 'finish',
                    'finish_by' => Auth::id()
                ]);
            Event_summary::create($request->all());

            if ($request->reportImg)  DocumentController::upload_eventImg('reportImg', $request->reportImg, $request->event_id);
            Notify::success("PROGRAM BERJAYA DISELESAIKAN!", "TUTUP PROGRAM", ["closeButton" => true]);

            return redirect('/reports');
        } catch (Throwable $e) {
            Notify::error("GAGAL MENGEMASKINI PROGRAM!", "TUTUP PROGRAM", ["closeButton" => true]);
            return redirect('/events/closed-events');
        }
    }

    public function listAllParticipants($event_id)
    {
        $participants_attendees = collect(Event_attendees::where(['event_id' => $event_id])->get());
        $attendees = $participants_attendees->map(function ($attendee) use ($participants_attendees) {
            return [
                'id' => $attendee->_id,
                'role' => strtoupper($attendee->participant->role->name),
                'name' => strtoupper($attendee->participant->details->fullName),
                'nric' => $attendee->participant->nric,
                'phone' => $attendee->participant->details->phoneNumber,
                'email' => $attendee->participant->email,
                'status' => strtoupper($attendee->status),
            ];
        });

        return DataTables::of($attendees)
            ->escapeColumns([])
            ->addIndexColumn()
            ->editColumn(
                'status',
                '
        @if($status == "Reject")
            <span  class = "badge  badge-danger">
            {{$status}}
            </span>
        @else
            <span  class = "badge  badge-success">
            {{$status}}
            </span>
        @endif
        
        '
            )
            ->make(true);
    }

    public function certificateLink($event_id)
    {
        $event = Event::where('_id', $event_id)->firstOrFail();
        return view('event.attendance.certificate')->with('event', $event);
    }

    public function createCertificate($event_id)
    {

        $event = Event::where('_id', $event_id)->firstOrFail();
        return view('event.attendance.createcertificate');
    }

    public function certificate(Request $request, $event_id)
    {
        set_time_limit(6000);
        $user_id = $request->input('user_id', Auth::id()); // Guna user login jika tiada dalam request
        $user = User::findOrFail($user_id);
        $usercollection = User::getUser($user);
        $event = Event::where('_id', $event_id)->firstOrFail();
        $pdf = PDF::loadView('event.attendance.certificate', compact('usercollection', 'event'));
        // Check if the user is an admin
        if ($user->roles_id === '617a07af5b8df0611c35c8b7') {
            // If admin, return a PDF preview
            return $pdf->stream('certificate.pdf');
        } else {
            // If not admin, download the PDF
            return $pdf->download('certificate.pdf');
        }

        // return view('event.attendance.certificate',compact('usercollection','event'));
    }


    public function certificateUser()
    {
        return view('event.attendance.certificate-user');
    }



    public function listCertificateUser()
    {
        set_time_limit(6000);

        // Determine the query based on the user role
        if (Auth::user()->role->name === 'admin') {
            // For admin, get all event_attendees
            $eventAttendees = Event_attendees::orderBy('event_id', 'DESC')->groupBy('event_id')->get();
        } else {
            // For non-admin users, filter event_attendees by user_id and status
            $eventAttendees = Event_attendees::where(['user_id' => Auth::id(), 'status' => 'approve'])
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        // Use collection to process the event attendees
        $eventcollection = collect($eventAttendees);
        $events = $eventcollection->map(function ($attendees) {
            return [
                'id' => $attendees->event_id,
                'name' => strtoupper($attendees->event->name),
                'start_date' => $attendees->event->date_start->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y '),
                'end_date' => $attendees->event->date_end->setTimezone(new DateTimeZone('Asia/Kuala_Lumpur'))->format('d/m/Y '),
                'category' => ($attendees->event->category) ? $attendees->event->category->name : 'Tiada Kategori',
                'type' => ($attendees->event->event_mode) ? strtoupper($attendees->event->event_mode) : 'Tiada Jenis',
                'location' => $attendees->event->location,
                'banner' => $attendees->event->bannerImg,
                'logo' => $attendees->event->logo,
                'fee' => $attendees->event->fee,
                'seats' => ($attendees->event->seats == -1) ? "Tiada Terhad" : $attendees->event->seats,
            ];
        });

        return view('event.attendance.certificate-user')
            ->with('events', $events);
    }




    public function eventsCount()
    {
        $string_todayDate = Carbon::now()->toDateString();
        $todayDate = Carbon::parse($string_todayDate);

        $events = Event_status::where('status', 'approve')->whereHas('event', function ($q) use ($todayDate) {
            return $q->where('register_before', '>=', $todayDate);
        })->orderBy('created_at', 'DESC')->get();

        $count = $events->count();
        return $count;
    }

    public function downloadReceipt($id)
    {
        $attendee = Event_attendees::find($id);
        if ($attendee && Storage::exists($attendee->receipt_file)) {
            $filePath = storage_path('app/' . $attendee->receipt_file);
            return response()->download($filePath);
        } else {
            Notify::error("FAIL TIDAK TERSEDIA", "RALAT", ["closeButton" => true]);
            return back();
        }
    }

    public function saveReportImages(Request $request)
    {
        if ($request->hasFile('reportImg')) {
            foreach ($request->file('reportImg') as $file) {
                DocumentController::upload_eventImg('reportImg', $file, $request->event_id);
            }
        }

        return back()->with('success', 'Images saved successfully!');
    }
}
