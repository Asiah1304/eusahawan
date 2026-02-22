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

use App\Models\Event\Audit\Auditor_event as Penazir;
use  App\Models\Event\Audit\Audit_mark;



use  App\Models\System_settings;
use  App\Models\User_roles as Roles;
use  App\Models\User;

use  App\Models\Document_upload as Upload;
use App\Models\Event\Event_attendance;
use App\Models\Event\Event_QrLink;
use App\Models\State;
use PDF;
use Carbon\Carbon;


class ReportController extends Controller
{
    public function index()
    {


        if (Gate::check('isSecretariatAndAdmin'))

            return view('event.finish-events')
                ->with('events', Event::all())
                ->with('programs', System_settings::where('tableName', 'Program Category')->get());

        else
            return view('report.index')
                ->with('programs', System_settings::where('tableName', 'Program Category')->get());
    }
    public function uploadFile(Request $request)
    {
        try {
            $files = $request->file('report_doc');
            $description = $request->report_desc;

            foreach ($files as $index => $file) {
                $desc = ($description[$index]) ? $description[$index] : '-';
                Upload::upload_file('report_user', Auth::id(), 'private', 'report', $file, $desc);
            }
            Notify::success("MUAT NAIK LAPORAN BERJAYA.", "LAPORAN", ["closeButton" => true]);
        } catch (Throwable $e) {
            Notify::error("MUAT NAIK LAPORAN BERJAYA.", "LAPORAN", ["closeButton" => true]);
        }
        return redirect('/reports');
    }
    public function reviewReport($id)
    {
        $event = Event::getEvent($id);
        $start_date = Carbon::createFromFormat('d/m/Y', $event['date_start']);
        $end_date = Carbon::createFromFormat('d/m/Y', $event['date_end']);


        $event_eloquent = Event::find($id);
        $records = collect([
            "event_duration" => $end_date->diffInDays($start_date) + 1,
            "total_participant" => $event_eloquent->attendees->count(),

        ]);
        return view('report.review-report')
            ->with('event', $event)
            ->with('budget', Event_summary::where('event_id', $id)->first())
            ->with('programs', System_settings::where('tableName', 'Program Category')->get())
            ->with('participants', Roles::whereNotIn('name', ['admin'])->get())
            ->with('penazirs', User::where(['isActive' => 1, 'isApproved' => 1, 'registerComplete' => 1])
                ->whereHas('role', function ($q) {
                    $q->whereIn('name', ['teacher', 'instructor', 'secretariat', 'admin']);
                })->get())
            ->with('expenses', System_settings::where('tableName', 'Budget Expenses Type')->get())
            ->with('reasons', System_settings::where('tableName', 'Payment Reason')->get())
            ->with('records', $records);
    }

    public function listAttendeesMark($event_id)
    {
        $audit_marks = Audit_mark::where('event_id', $event_id)->get();

        $total_per_auditor = $audit_marks->map(function ($mark) use ($event_id) {
            $total = 0;
            $mark_array = $mark->mark;
            foreach ($mark_array as $value) {
                $total += $value;
            }
            return [
                'attendees_id' => $mark->attendees_id,
                'name' => $mark->auditee->participant->details->fullName,
                'nric' => $mark->auditee->participant->nric,
                'role' => $mark->auditee->participant->role->name,
                'email' => $mark->auditee->participant->email,
                'total' => ($total / (100 * count($mark_array))),
            ];
        });

        $total_per_attendees = collect($total_per_auditor)->groupBy('attendees_id');
        $total = $total_per_attendees->mapWithKeys(function ($group, $key) {
            return [
                $key =>
                [
                    'attendees_id' => $key, // $key is what we grouped by, it'll be constant by each  group of rows
                    'name' => $group->first()['name'],
                    'nric' => $group->first()['nric'],
                    'role' => $group->first()['role'],
                    'email' => $group->first()['email'],
                    'mark' => ($group->sum('total') / $group->count()) * 100,

                ]
            ];
        })->values();
        return DataTables::of($total)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn(
                'action',
                '<a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT BUTIRAN" href="/reports/view-marks-details/{{$attendees_id}}">
            <i class="fa fa-eye"></i>
        </a>  
        '
            )
            ->make(true);
    }

    public function listAttendance($event_id)
    {
        $participants = collect(Event_attendees::where('event_id', $event_id)->where('status', 'approve')->with(['attendance.qr'])->get());
        $event = Event::find($event_id);
        $duration = Carbon::parse($event->date_end)->diffInDays(Carbon::parse($event->date_start)) + 1;
        $attendance = $participants->map(function ($attendee) use ($event_id, $duration) {
            $present = $attendee->attendance->where('event_id', $event_id)->count();
            $sessionParticipated = implode(', ', $attendee->attendance->where('event_id', $event_id)->pluck('qr.qr_session')->toArray()) ?? 'N/A';
            $totalSessions = Event_QrLink::where('event_id', $event_id)->count();
            $absent = max(0, $totalSessions - $present); // Kira jumlah tidak hadir berdasarkan QR

            $data = array();
            if (in_array($attendee->participant->role->name, array('student', 'teacher', 'instructor', 'entrepreneur', 'secretariat'), true)) {
                $data['institution'] = ($attendee->participant->institution) ? $attendee->participant->institution->name : 'Not Assigned';
                $data['company'] = ($attendee->participant->company) ? $attendee->participant->company->name : 'No Company Name';
            }

            $data = array_merge(
                $data,
                [
                    'id' => $attendee->participant->_id,
                    'name' => $attendee->participant->details->fullName,
                    'nric' => $attendee->participant->nric,
                    'role' => $attendee->participant->role->name,
                    'email' => $attendee->participant->email,
                    'phoneNumber' => $attendee->participant->details->phoneNumber,
                    'present' => $present,
                    'absent' => $absent,
                    'sessionParticipated' => $sessionParticipated,
                ]
            );
            return $data;
        });
        return DataTables::of($attendance)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn(
                'action',
            function ($row) use ($event_id) {
                return '<a class="btn btn-labeled btn-danger" type="button" 
                        data-toggle="tooltip" data-placement="top" 
                        title="LAPORAN NAZIRAN" 
                        href="/reports/report-naziran/' . $event_id . '/' . $row['id'] . '" target="_blank">
                        <i class="fa fa-file-pdf-o"></i>
                    </a>';
            }
            )
            ->make(true);
    }

    public function viewPenaziranDetails($id)
    {
        $attandee_mark = Audit_mark::where('attendees_id', $id)->get();
        return view('report.penaziran-details')->with('attandees', $attandee_mark);
    }

    public function indexSekolah()
    {
        $states = State::get();
        return view('eusahawan.institution.report-institution')->with('states', $states);
    }

    public function indexUser()
    {
        $participants = User::with('details')->where('role', '!=', 'admin')->get();
        return view('eusahawan.user.report-user')->with('roles', Roles::where('name', '<>', 'admin')->get())->with('participants', $participants);
    }

    public function indexUserDetails($id)
    {
        $user = User::with('details')->where('_id', $id)->first();
        $eventAttendances = Event_attendance::where('user_id', $id)->with('event')->get();
        return view('eusahawan.user.report-user-details')->with('user', $user)->with('eventAttendances', $eventAttendances);
    }

    public function indexUsahawan()
    {
        return view('eusahawan.user.report-usahawan');
    }

    public function indexEvent($id)
    {
        $event = Event::getEvent($id);

        // Ambil peserta yang telah diluluskan untuk program ini
       /*$participants = Event_attendees::where('event_id', $id)
            ->where('status', 'approve')
            ->with(['participant.details', 'participant.institution'])
            ->get()
            ->map(function ($attendee) {
                return [
                    'name' => optional($attendee->participant->details)->fullName, // Nama Peserta
                    'institution' => optional($attendee->participant->institution)->name, // Nama Sekolah
                ];
            });*/

        $participants = Event_attendees::where('event_id', $id)
            ->where('status', 'approve')
            ->with(['participant.details', 'participant.institution'])
            ->get()
            ->map(function ($attendee) {
                return [
                    'name' => optional(optional($attendee->participant)->details)->fullName,
                    'institution' => optional(optional($attendee->participant)->institution)->name,
                ];
            });

        // Senarai institusi unik berdasarkan peserta
        $institutions = $participants->pluck('institution')->filter()->unique()->values();

        return view('report.report-event')
            ->with('event', $event)
            ->with('roles', Roles::whereNotIn('name', ['admin'])->get())
            ->with('programs', System_settings::where('tableName', 'Program Category')->get())
            ->with('participants', $participants) // Hantar senarai peserta ke Blade
            ->with('institutions', $institutions); // Hantar senarai institusi unik ke Blade
    }

    public function generateFullReport($id)
    {
        // Ambil maklumat event dengan eager loading
        $event = Event::with(['category', 'participants', 'attendees', 'expenses'])->findOrFail($id);

        // Format tarikh (guna 'hingga' jika tarikh berbeza)
        $startDate = Carbon::parse($event->date_start)->format('d/m/Y');
        $endDate = Carbon::parse($event->date_end)->format('d/m/Y');
        $formattedDate = ($startDate == $endDate) ? $startDate : "$startDate HINGGA $endDate";

        // Format yuran pendaftaran (percuma jika <1)
        $eventFee = ($event->fee < 1) ? 'PERCUMA' : 'RM ' . number_format($event->fee, 2);

        // Ambil jumlah kehadiran
        $attendeesCount = $event->attendees->count();

        // Ambil data bajet dari `event_summary`
        $budget = Event_summary::where('event_id', $id)->first();

        // Ambil semua perbelanjaan event dari `event_expenses`
        $expenseTypes = System_settings::where('tableName', 'Budget Expenses Type')->pluck('name', '_id');
        $expenses = $event->expenses->map(function ($expense) use ($expenseTypes) {
            return [
                'name' => strtoupper($expenseTypes[$expense->expenses_type_id] ?? 'UNKNOWN'),
                'allocation' => $expense->expenses ?? 0 // Nilai 'expenses' sebagai peruntukan
            ];
        });

        // Ambil peserta dan kehadiran
        $participants = Event_attendees::with([
            'participant.details',
            'participant.institution',
            'participant.company',
            'attendance.qr' // Ambil QR dari attendance
        ])
            ->where('event_id', $id)
            ->where('status', 'approve')
            ->get();

        $duration = Carbon::parse($event->date_end)->diffInDays(Carbon::parse($event->date_start)) + 1;

        $attendance = $participants->map(function ($attendee) use ($id, $duration) {
            return [
                'name' => strtoupper(optional($attendee->participant->details)->fullName ?? '-'),
                'nric' => strtoupper($attendee->participant->nric ?? '-'),
                'role' => strtoupper($attendee->participant->role->name ?? '-'),
                'email' => $attendee->participant->email ?? '-',
                'phoneNumber' => $attendee->participant->details->phoneNumber ?? '-',
                'institution' => strtoupper(optional($attendee->participant->institution)->name ?? 'TIDAK DITETAPKAN'),
                'company' => strtoupper(optional($attendee->participant->company)->name ?? '-'),
                'present' => $attendee->attendance->where('event_id', $id)->count(), // Kira jumlah kehadiran
                'absent' => max(0, Event_QrLink::where('event_id', $id)->count()- $attendee->attendance->where('event_id', $id)->count()),
                'sessionParticipated' => implode(', ', $attendee->attendance->where('event_id', $id)->pluck('qr.qr_session')->toArray()) ?? 'N/A'
            ];
        });

        // Ambil penazir TANPA status penilaian
        $penazirs = Penazir::with('user.details', 'user.role')->where('event_id', $id)->get()->map(function ($penazir) {
            return [
                'name' => strtoupper(optional(optional($penazir->user)->details)->fullName ?? '-'),
                'nric' => strtoupper(optional($penazir->user)->nric ?? '-'),
                'role' => strtoupper(optional(optional($penazir->user)->role)->name ?? '-'),
            ];
        });        

        // Generate PDF dengan Blade View
        $pdf = PDF::loadView('report.full-report', compact(
            'event',
            'attendeesCount',
            'formattedDate',
            'eventFee',
            'attendance',
            'budget',
            'expenses',
            'penazirs'
        ))->setPaper('A4', 'landscape');

        // Nama fail PDF
        $fileName = 'LAPORAN PENUH AKTIVITI_PROGRAM ' . strtoupper($event->name) . '.pdf';

        return $pdf->download($fileName);
    }

    public function generateNaziranPDF($event_id, $participant_id)
    {
        $event = Event::with(['category', 'audit_item'])->findOrFail($event_id);
        $participant = User::findOrFail($participant_id);

        $nazirs = Penazir::where('event_id', $event_id)
            ->with(['user.details', 'user.role'])
            ->get()
            ->map(function ($penazir) {
                return [
                    'name' => strtoupper(optional(optional($penazir->user)->details)->fullName ?? '-'),
                    'nric' => strtoupper(optional($penazir->user)->nric ?? '-'),
                    'role' => strtoupper(optional(optional($penazir->user)->role)->name ?? '-'),
                ];
            });

        $attendees_id = Event_attendees::where('event_id', $event_id)
            ->where('user_id', $participant_id)
            ->first()->_id;
        $attandees = Audit_mark::where('attendees_id', $attendees_id)->get();

        // Generate PDF
        $pdf = PDF::loadView('report.naziran-report', compact('event', 'participant', 'nazirs', 'attandees'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('LAPORAN NAZIRAN ' . strtoupper($participant->details->fullName) . '.pdf');
    }
}