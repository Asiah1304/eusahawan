<?php

namespace App\Http\Controllers;

use App\Imports\UsersImport;
use Illuminate\Http\Request;
use  App\Models\User_roles as Roles;
use  App\Models\User_details as UserDetails;
use  App\Models\User_occupation as Occupation;
use  App\Models\User;
use  App\Models\State;
use  App\Models\Region;
use App\Models\Institution_status;
use  App\Models\Document_upload as Upload;
use App\Models\Event\Event;
use App\Models\Event\Event_attendance;
use App\Models\Event\Event_expense;
use App\Models\Notice;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Carbon\Carbon;
use Helmesvs\Notify\Facades\Notify;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use PDF;
// use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\Event\Event_status as Event_status;
use Spatie\MediaLibrary\Conversions\ImageGenerators\Pdf as ImageGeneratorsPdf;

class UserController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth.lock');
    }

    public function notice()
    {
        $notices = Notice::where('start', '<=', now())
            ->where('end', '>=', now())
            ->where(function ($query) {
                if (Auth::user()->role->name != 'admin') {
                    return $query->where('role', 'all')
                        ->orWhere('role', '=', Auth::user()->role->name);
                }
            })
            ->get();

        if (Auth::user()->role->name == 'admin') {
            // Remove duplicate titles for admin
            $uniqueNotices = $notices->unique('title');
            return $uniqueNotices->values()->all();
        }

        return $notices;
    }


    public function index()
    {

        if (Auth::check()) {
            $user = Auth::user()->role->name;
            $status = Auth::user()->registerComplete;
            $isApproved = Auth::user()->isApproved;
            if (!Auth::user()->role->name == "teacher") {
                if (!$status || !$isApproved) {
                    $timeline = Carbon::now()->diffForHumans(Auth::user()->updated_at);
                    Notify::error("AKAUN TERTANGGUH PADA PENGESAHAN PENTADBIR", "AMARAN", ["closeButton" => true]);
                    $timeline1 = "dfd";
                    return redirect('account-pending');
                }
            } else {
                if (!$status) {
                    $timeline = Carbon::now()->diffForHumans(Auth::user()->updated_at);
                    $timeline1 = "dfd";
                    Notify::error("BUTIRAN AKAUN TIDAK LENGKAP. SILA LENGKAPKAN.", "AMARAN", ["closeButton" => true]);
                    return redirect('account-pending');
                }
                if (!$isApproved) {
                    $timeline = Carbon::now()->diffForHumans(Auth::user()->updated_at);
                    Notify::error("AKAUN TERTANGGUH PADA PENGESAHAN SEKRETERIAT.", "AMARAN", ["closeButton" => true]);
                    return redirect('account-pending');
                }
            }


            $entrepreneur = User::whereHas('role', function ($q) {
                $q->whereIn('name', ['entrepreneur']);
            })->count();
            $users = User::whereNotNull('last_seen')->where('last_seen', '>', now()->subMinutes(2))->count();
            $events = Event_status::where('status', 'approve')->count();


            $result = Event_expense::whereHas('event', function ($q) {
                return $q->whereHas('status', function ($w) {

                    return $w->where('status', 'approve');
                });
            })->get();
            $total = 0;

            foreach ($result as $data) {
                $total += number_format((float)$data->expenses, 2, '.', '');
            }

            return view('dashboard')
                ->with('entrepreneur', $entrepreneur)
                ->with('users', $users)
                ->with('events', $events)
                ->with('expenses', $total)
                ->with('user', $user)
                ->withSuccess('Signed in');
        }
    }

    public function profile()
    {
        if (Auth::check()) {
            $user = Auth::User();
            $usercollection = User::getUser($user);
            $instcollection = Institution_status::where('isApproved', 1)->get();
            //check if users did upload nric before
            $nric_pdf = Upload::retrieve_file('users', $user->_id)->first();

            // return Auth::user()->mentee->mentor;


            if (in_array(Auth::user()->role->name, ['student'])) {
                $mentorcollection = (Auth::user()->mentee) ? collect(Auth::user()->mentee->mentor->details) : collect();
            } else {
                $mentorcollection = collect();
            }


            return view('user.user-profile')->with('user', $usercollection)
                ->with('states', State::get())
                ->with('nric_file', collect($nric_pdf))
                ->with('institutions', $instcollection)
                ->with('mentor', $mentorcollection)
                ->withSuccess('You have signed-in');
        }
        Notify::error("TIADA AKSES KEBENARAN.", "AMARAN", ["closeButton" => true]);
        return redirect("login")->withSuccess('TIADA AKSES KEBENARAN.');
    }

    public function updateProfile(Request $request, $id)
    {
        $user_now = User::where('_id', '=', $id)->first();

        $data = $request->validate([
            'fullName' => 'required',
            'phoneNumber' => 'required',
            'address' => 'required',
            'state_id' => 'required',
            'region_id' => 'required',
            'postcode' => 'required',
            'email' => 'required'
        ]);
        
        if ($user_now->role->name == "teacher" && in_array(Auth::user()->role->name, ["secretariat", "admin"])) {
            $data_institution = $request->validate([
                'institution_id' => 'required',
            ]);
        }

        // if ($user_now->role->name == "student" && in_array(Auth::user()->role->name, ["secretariat", "admin", "teacher"])) {
        //     $data_mentor = $request->validate([
        //         'mentor_id' => 'required',
        //         ]);
        // }

        $user = User::where('_id', $id)->firstOrFail();
        if (!$user->registerComplete) {
            $results = User::updateUser($request, $id);
            Notify::success("BERJAYA MENGEMASKINI PROFIL. SILA TUNGGU PENGESAHAN PENTADBIR.", "BERJAYA", ["closeButton" => true]);
            return redirect('account-pending');
        }

        if (($user->registerComplete == 1) and ($user->isApproved == 1)) {
            if ($user_now->role->name == "teacher" && in_array(Auth::user()->role->name, ["secretariat", "admin"])) {
                $user->update(["institution_id" => $data_institution["institution_id"]]);
            }
            // if ($user_now->role->name == "student" && in_array(Auth::user()->role->name, ["secretariat", "admin", "teacher"])) {
            //     $user->update(["mentor_id" =>$data_mentor["mentor_id"]]);           
            // }
            $results = User::updateUser($request, $id);
            Notify::success("BERJAYA MENGEMASKINI PROFIL.", "BERJAYA", ["closeButton" => true]);
            return redirect()->back();
        }

        $results = User::updateUser($request, $id);
        Notify::success("BERJAYA MENGEMASKINI PROFIL. SILA TUNGGU PENGESAHAN PENTADBIR.", "BERJAYA", ["closeButton" => true]);
        return redirect('account-pending');
    }


    public function getRegion(Request $request)
    {
        $region = Region::where('state_id', $request->state_id)->get();
        return $region;
    }

    public function userDetail($id)
    {

        $user_now = Auth::user();
        $user = User::findOrFail($id);
        $usercollection = User::getUser($user);
        //check if users did upload nric before
        $nric_pdf = Upload::retrieve_file('users', $user->_id)->first();

        //protect cross institution
        if ($user_now->role->name == "teacher") {
            if ($user_now->institution_id != $user->institution_id) {
                return back();
            }
        }

        if (in_array(User::findOrFail($id)->role->name, ['teacher', 'entrepreneur', 'secretariat'])) {
            $roles =  Roles::select('_id as id', 'name')->where([
                ['name', '<>', 'admin'],
                ['name', '<>', 'student'],
                ['name', '<>', 'instructor'],
                ['name', '<>', 'secretariat']
            ])->get();
        }


        if (in_array($usercollection['role'], ['student', 'entrepreneur'])) {
            //  $mentorcollection = ($user->mentee) ? collect($user->mentee->mentor->details) : collect();
            // $mentorcollection = collect($user->institution->users->where(['roles_id','=', Roles::where('name', "teacher"),'year', $user->year])->first()->_id);\

            // dd(collect($user->userarchives->where(['roles_id' => Roles::where('name', "teacher"), 'year' => 2022])->first()->user));
            // $mentor = User::where('_id', $user->mentor_id)->first();
            $mentor = collect();
            $mentorcollection = collect();
            $roles =  Roles::select('_id as id', 'name')->where('_id', '=', $user->roles_id)->get();
        } else {
            $mentor = collect();
            $mentorcollection = collect();
        }
        if (in_array(Auth::user()->role->name, ['secretariat', 'admin']) && $user->isActive == 0 && $user->registerComplete == 0) {
            $notActive = 1;
        } else {
            $notActive = 0;
        }

        $institutions  = Institution_status::where('isApproved', 1)->get();
        return view('eusahawan.user.detail')->with('user', $usercollection)
            ->with('mentorcollection', $mentorcollection)
            ->with('roles', $roles)
            ->with('user_id', $user->_id)
            ->with('user_', $user)
            ->with('regions', Region::get())
            ->with('states', State::get())
            ->with('mentor', $mentor)
            ->with('nric_file', collect($nric_pdf))
            ->with('institutions', $institutions)
            ->with('notActive', $notActive)
            ->with('isStudent', in_array($usercollection['role'], ['student']) ? 1 : 0);
    }


    public function userBanned($id)
    {

        $user = User::findOrFail($id);
        $user->update(["isBanned" => 1]);
        Notify::success("BERJAYA BAN PENGGUNA.", "BERJAYA", ["closeButton" => true]);
        return redirect()->back();
    }

    public function userPermitted($id)
    {

        $user = User::findOrFail($id);
        $user->update(["isBanned" => 0]);
        Notify::success("BERJAYA MENGESAHKAN PENGGUNA.", "BERJAYA", ["closeButton" => true]);
        return redirect()->back();
    }


    public function userActivated($id)
    {
        $user = User::findOrFail($id);
        $user->update(["isActive" => 1]);
        Notify::success("BERJAYA MENGESAHKAN PENGGUNA.", "BERJAYA", ["closeButton" => true]);
        return redirect()->back();
    }

    public function userApproved($id)
    {

        $user = User::findOrFail($id);
        $user->update(["isApproved" => 1]);
        Notify::success("BERJAYA MENGESAHKAN PENGGUNA.", "BERJAYA", ["closeButton" => true]);
        return redirect()->back();
    }


    public function updateInstitutionIstutor(Request $request, $id)
    {


        $data = $request->validate([
            'institution_id' => 'required',
        ]);
        $user = User::where('_id', $id)->firstOrFail();
        $user->update(["institution_id" => $data["institution_id"]]);

        if (Auth::user()->role->name == 'admin' || Auth::user()->role->name == 'secretariat') {
            Notify::success("BERJAYA MENGEMASKINI SEKOLAH.", "BERJAYA", ["closeButton" => true]);
            return redirect()->back();
        } else {

            Notify::success("BERJAYA MENGEMASKINI SEKOLAH.", "BERJAYA", ["closeButton" => true]);
            return redirect('mye-usahawan/view-list-institution');
        }
    }

    public function listUsers($role)
    {

        if (in_array($role, ["teacher"])) {
            $users = User::whereHas('role', function ($q) use ($role) {
                $q->where('name', $role);
            })->where([
                'isApproved' => 1,
                'registerComplete' => 1
            ])->get();
        } else {
            $users = User::whereHas('role', function ($q) use ($role) {
                $q->where('name', $role);
            })
                ->where([
                    'isApproved' => 1,
                    'registerComplete' => 1
                ])
                ->get();
        }



        $usercollection = collect($users);
        $users = $usercollection->map(function ($user) use ($usercollection) {
            $data = array();
            if (in_array($user->role->name, array('teacher', 'instructor'), true)) {
                $data['institution'] = ($user->institution) ? $user->institution->name : 'Not Assigned';
            } else if (in_array($user->role->name, array('student'), true)) {
                $data['institution'] = ($user->institution) ? $user->institution->name : 'Not Assigned';
                $data['institution_category'] = ($user->institution) ? $user->institution->type : 'Not Assigned';
            } else if ($user->role->name == 'entrepreneur') {
                $data['company'] = ($user->company) ? $user->company->name : 'No Company Name';
                //$data['sector'] = ($user->company) ? $user->company->sector->name : 'No Sector';
                $data['sector'] = ($user->company && $user->company->sector)? $user->company->sector->name: 'No Sector';
                $data['state_company'] = ($user->company) ? $user->company->state->name : 'No State';
                $data['region_company'] = ($user->company && $user->company->region) ? $user->company->region->name : 'No Region';
                $data['created_at'] = ($user->company) ? $user->company->dateEstablished : 0000;
            }

            $data = array_merge(
                $data,
                [
                    'id' => $user->_id,
                    //'fullName' => strtoupper($user->details->fullName),
                    'fullName' => strtoupper(optional($user->details)->fullName),
                    'nric' => $user->nric,
                    'email' => $user->email,
                    'phoneNumber' => optional($user->details)->phoneNumber ?? 'N/A',
                    //'phoneNumber' => ($user->details->phoneNumber) ? $user->details->phoneNumber : "N/A",
                    'year' => ($user->year) ? $user->year : "N/A",
                    //'state' => ($user->details->state) ? collect($user->details->state)->get('name') : "N/A",
                    'state' => optional(optional($user->details)->state)['name'] ?? 'N/A',
                    'region' => optional(optional($user->details)->region)['name'] ?? 'N/A',

                    //'region' => ($user->details->region) ? collect($user->details->region)->get('name') : "N/A",
                    'role' => $user->role->name,
                    'isBanned' => $user->isBanned,
                    'isApproved' => $user->isApproved,
                    'isActive' => $user->isActive,
                    'registerComplete' => $user->registerComplete
                ]
            );

            return $data;
        });


        // <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="In Progress" href="/mye-usahawan/{{$role}}/{{$id}}">
        // <i class="fa fa-spinner"></i>
        // </a>
        return DataTables::of($users)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @can("isSecretariatAndAdmin")
        @if($registerComplete==0)
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="DALAM PROSES" >
        <i class="fa fa-spinner"></i>
        </a>
        @else
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/mye-usahawan/{{$role}}/{{$id}}">
        <i class="fa fa-pencil-square-o"></i>
        </a>
        @if($isBanned == 0 && $isActive==1 && !$isApproved==0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock"></i>
        </a>
        @endif
        @if($isBanned == 0 && $isApproved == 0)
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/mye-usahawan/approved/{{$role}}/{{$id}}">
            <i class="fa fa-check"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock"></i>
        </a>
        @endif
        @endif
      
        @endcan
        @cannot("isSecretariatAndAdmin")
        @if($isBanned == 0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock"></i>
        </a>
        @endif
        @endcannot
       
        ')
            ->make(true);
    }

    public function listUsahawan(Request $request, $role)
    {
       
        // Start building the query
        $sektor = $request->input('sector');
        $tahunditubuhkan = $request->input('dateEstablished'); 
        $district = $request->input('district');
        $umur = $request->input('umur'); 
        $jantina = $request->input('jantina'); 


        $query = User::whereHas('role', function ($q) use ($role) {
            $q->where('name', $role);
        })
        ->where('isApproved', 1)
        ->where('registerComplete', 1);

        // Apply filters if present
        if (!empty($sektor)) {
           // var_dump('here');die;
            $query->whereHas('company', function ($q) use ($sektor) {
                $q->where('sector', $sektor);
            });
        }


        if (!empty($district)) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('region', $request->district);
            });
        }

        if (!empty($umur)) {
            $targetYear = date('Y') - (int) $request->umur;
            $query->whereRaw([
                '$expr' => [
                    '$eq' => [
                        ['$year', ['$dateFromString' => ['dateString' => ['$concat' => ['20', ['$substr' => ['$nric', 0, 2]]]]]]],
                        $targetYear
                    ]
                ]
            ]);
        }

        if (!empty($jantina)) {
            $isMale = $request->jantina == 'L';

            $query->whereRaw([
                '$expr' => [
                    '$eq' => [
                        ['$mod' => [['$toInt' => ['$substr' => ['$nric', ['$subtract' => [['$strLenCP' => '$nric'], 1]], 1]]], 2]],
                        $isMale ? 1 : 0
                    ]
                ]
            ]);
        }

        if (!empty($tahunditubuhkan)) {
            $dateParts = explode('/', $request->dateEstablished);
            $month = (int)$dateParts[0];
            $year = (int)$dateParts[1];

            $query->whereHas('company', function ($q) use ($month, $year) {
                $q->whereMonth('dateEstablished',
                    $month
                )
                ->whereYear('dateEstablished', $year);
            });
        }

        // Get the filtered results
        $users = $query->get();
        $usercollection = collect($users);
        $users = $usercollection->map(function ($user) use ($usercollection) {

            $data = array();
                $data['company'] = ($user->company) ? $user->company->name : 'No Company Name';
                //$data['sector'] = ($user->company) ? $user->company->sector->name : 'No Sector';
                $data['sector'] = ($user->company && $user->company->sector)? $user->company->sector->name: 'No Sector';
                $data['state_company'] = ($user->company) ? $user->company->state->name : 'No State';
                $data['region_company'] = ($user->company && $user->company->region) ? $user->company->region->name : 'No Region';
                $data['postcode_company'] = $user->company ? $user->company->postcode : 'No Postcode';
                $data['created_at'] = ($user->company) ? $user->company->dateEstablished : 0000;

            $data = array_merge(
                $data,
                [
                    'id' => $user->_id,
                    'fullName' => strtoupper($user->details->fullName),
                    'nric' => $user->nric,
                    'email' => $user->email,
                    'phoneNumber' => ($user->phoneNumber) ? $user->phoneNumber : "N/A",
                    'umur' => $user->calculateAge(),
                    'jantina' => $user->calculateGender(),
                    'year' => ($user->year) ? $user->year : "N/A",
                    'state' => ($user->details->state) ? collect($user->details->state)->get('name') : "N/A",
                    'region' => ($user->details->region) ? collect($user->details->region)->get('name') : "N/A",
                    'role' => $user->role->name,
                    'isBanned' => $user->isBanned,
                    'isApproved' => $user->isApproved,
                    'isActive' => $user->isActive,
                    'registerComplete' => $user->registerComplete
                ]
            );

            return $data;
        });


        // <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="In Progress" href="/mye-usahawan/{{$role}}/{{$id}}">
        // <i class="fa fa-spinner"></i>
        // </a>
        return DataTables::of($users)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @can("isSecretariatAndAdmin")
        @if($registerComplete==0)
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="DALAM PROSES" >
        <i class="fa fa-spinner"></i>
        </a>
        @else
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/mye-usahawan/{{$role}}/{{$id}}">
        <i class="fa fa-pencil-square-o"></i>
        </a>
        @if($isBanned == 0 && $isActive==1 && !$isApproved==0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock"></i>
        </a>
        @endif
        @if($isBanned == 0 && $isApproved == 0)
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/mye-usahawan/approved/{{$role}}/{{$id}}">
            <i class="fa fa-check"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock"></i>
        </a>
        @endif
        @endif
      
        @endcan
        @cannot("isSecretariatAndAdmin")
        @if($isBanned == 0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock"></i>
        </a>
        @endif
        @endcannot
       
        ')
            ->make(true);
    }
    /*public function listUsahawan(Request $request, $role)
    {
        // Filters
        $sektor = $request->sector;
        $tahunditubuhkan = $request->dateEstablished;
        $district = $request->district;
        $umur = $request->umur;
        $jantina = $request->jantina;

        // Base query
        $query = User::whereHas('role', function ($q) use ($role) {
                $q->where('name', $role);
            })
            ->where('isApproved', 1)
            ->where('registerComplete', 1);

        // ===========================
        // FILTERS
        // ===========================

        if (!empty($sektor)) {
            $query->whereHas('company', function ($q) use ($sektor) {
                $q->where('sector', $sektor);
            });
        }

        if (!empty($district)) {
            $query->whereHas('details', function ($q) use ($district) {
                $q->where('region', $district);
            });
        }

        // FILTER AGE (based on NRIC first two digits)
        if (!empty($umur)) {
            $targetYear = date('Y') - (int)$umur;

            $query->whereRaw("
                2000 + SUBSTRING(nric, 1, 2) = ?
                OR
                1900 + SUBSTRING(nric, 1, 2) = ?
            ", [$targetYear, $targetYear]);
        }

        // FILTER GENDER (last digit odd = male, even = female)
        if (!empty($jantina)) {
            $mod = ($jantina == 'L') ? 1 : 0;

            $query->whereRaw("MOD(RIGHT(nric, 1), 2) = ?", [$mod]);
        }

        // FILTER COMPANY YEAR ESTABLISHED
        if (!empty($tahunditubuhkan)) {
            $dateParts = explode('/', $tahunditubuhkan);
            $month = (int)$dateParts[0];
            $year = (int)$dateParts[1];

            $query->whereHas('company', function ($q) use ($month, $year) {
                $q->whereMonth('dateEstablished', $month)
                ->whereYear('dateEstablished', $year);
            });
        }

        // ==========================
        // GET RESULT
        // ==========================

        $usercollection = $query->get();

        // MAP FOR DATATABLES
        $users = $usercollection->map(function ($user) {
            return [
                'id'       => $user->id,
                'nric' => $user->nric,
                'fullName' => strtoupper($user->details->fullName),
                'jantina' => $user->calculateGender(),
                'umur' => $user->calculateAge(),
                'sector'   => $user->company->sector->name ?? '-',
                'company'  => $user->company->name ?? '-',
                'state_company' => ($user->company) ? collect($user->company->state)->get('name') : "No State",
                'region_company' => ($user->company && $user->company->region) ? collect($user->company->region)->get('name') : "No Region",
                 'postcode_company' => $user->company ? $user->company->postcode : 'No Postcode',
                'created_at' => ($user->company) ? $user->company->dateEstablished : 0000,
                'year' => ($user->year) ? $user->year : "N/A",
                'role' => $user->role->name,
                'isBanned' => $user->isBanned,
                'isApproved' => $user->isApproved,
                'isActive' => $user->isActive,
                'registerComplete' => $user->registerComplete
            ];
        });

        return DataTables::of($users)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @can("isSecretariatAndAdmin")
        @if($registerComplete==0)
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="DALAM PROSES" >
        <i class="fa fa-spinner"></i>
        </a>
        @else
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/mye-usahawan/{{$role}}/{{$id}}">
        <i class="fa fa-pencil-square-o"></i>
        </a>
        @if($isBanned == 0 && $isActive==1 && !$isApproved==0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock"></i>
        </a>
        @endif
        @if($isBanned == 0 && $isApproved == 0)
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/mye-usahawan/approved/{{$role}}/{{$id}}">
            <i class="fa fa-check"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock"></i>
        </a>
        @endif
        @endif
      
        @endcan
        @cannot("isSecretariatAndAdmin")
        @if($isBanned == 0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock"></i>
        </a>
        @endif
        @endcannot
       
        ')
            ->make(true);
    }

 */

    public function accountPending()
    {
        if (!Auth::user()->isApproved == 1) {
            return view('user.account-pending');
        } else {
            return redirect('/home');
        }
    }



    public function listPendingUsers($role)
    {

        if (in_array($role, ["teacher"])) {
            $users = User::whereHas('role', function ($q) use ($role) {
                $q->where('name', $role);
            })->where(['isApproved' => 0])->get();
        } else {
            $users = User::whereHas('role', function ($q) use ($role) {
                $q->where('name', $role);
            })
                ->where([
                    'isActive' => 1,
                    'isApproved' => 0,
                    'registerComplete' => 1
                ])
                ->get();
        }



        $usercollection = collect($users);
        $users = $usercollection->map(function ($user) use ($usercollection) {
            $data = array();
            if (in_array($user->role->name, array('student', 'teacher', 'instructor'), true)) {
                $data['institution'] = ($user->institution) ? $user->institution->name : 'Not Assigned';
            } else if (in_array($user->role->name, array('student'), true)) {
                $data['institution'] = ($user->institution) ? $user->institution->name : 'Not Assigned';
            } else if ($user->role->name == 'entrepreneur') {
                $data['company'] = ($user->company) ? $user->company->name : 'No Company Name';
                $data['sector'] = ($user->company) ? $user->company->sector->name : 'No Sector';
                $data['state_company'] = ($user->company) ? $user->company->state->name : 'No State';
                $data['region_company'] = ($user->company) ? $user->company->region->name : 'No Region';
                $data['created_at'] = ($user->company) ? $user->company->dateEstablished : 0000;
            }

            $nricfile = collect(Upload::retrieve_file('users', $user->_id)->first());
            $data = array_merge(
                $data,
                [
                    'id' => $user->_id,
                    'fullName' => strtoupper($user->details->fullName),
                    'nric' => $user->nric,
                    'email' => $user->email,
                    'phoneNumber' => ($user->phoneNumber) ? $user->phoneNumber : "N/A",
                    'year' => ($user->year) ? $user->year : "N/A",
                    'state' => ($user->details->state) ? collect($user->details->state)->get('name') : "N/A",
                    'region' => ($user->details->region) ? collect($user->details->region)->get('name') : "N/A",
                    'role' => $user->role->name,
                    'isBanned' => $user->isBanned,
                    'isApproved' => $user->isApproved,
                    'isActive' => $user->isActive,
                    'registerComplete' => $user->registerComplete,
                    'icdoc' => (count($nricfile) != 0) ? '<a href="/download?path=' . $nricfile->get("path") . '">' . $nricfile->get("name") . '</a>' : "N/A"
                ]
            );

            return $data;
        });


        // <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="In Progress" href="/mye-usahawan/{{$role}}/{{$id}}">
        // <i class="fa fa-spinner"></i>
        // </a>
        return DataTables::of($users)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @can("isSecretariatAndAdmin")
        @if($registerComplete==0)
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="DALAM PROSES" >
        <i class="fa fa-spinner" style="color:white;"></i>
        </a>
        @else
        @if($isBanned == 0 && $isActive==1 && !$isApproved==0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock" style="color:white;"></i>
        </a>
        @endif
        @if($isBanned == 0 && $isApproved == 0)
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/mye-usahawan/approved/{{$role}}/{{$id}}">
            <i class="fa fa-check" style="color:white;"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock" style="color:white;"></i>
        </a>
        @endif
        @endif
      
        @endcan
        @if(in_array($role,["student"]))
        <a  class="btn btn-labeled btn-success text-white" type="button"  data-placement="top" data-title="LANTIK" data-toggle="modal" data-target="#assign-mentor" data-value="{{$fullName}}" data-id="{{$mentor_id}}" data-mentor="{{$mentor_name}}" data-href="/mye-usahawan/assign-supervision/{{$id}}">
            <i class="fa fa-user" style="color:white;"></i>
        </a>  
        @endif
        @cannot("isSecretariatAndAdmin")
        @if($isBanned == 0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock" style="color:white;"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock" style="color:white;"></i>
        </a>
        @endif
        @endcannot
       
        ')
            ->make(true);
    }










    public function inactiveUser()
    {

        return view('eusahawan.user.inactive')
            ->with('roles', Roles::where(['name', '<>', 'secretariat'])->get());
    }

    public function listInactiveUser()
    {

        $users = User::where('isActive', 0)->get();

        $usercollection = collect($users);

        $users = $usercollection->map(function ($user) use ($usercollection) {

            return [
                'id' => $user->_id,
                'fullName' => strtoupper($user->details->fullName),
                'nric' => $user->nric,
                'roles' => strtoupper($user->role->name),
                'email' => $user->email,
                'state' => collect($user->details->state)->get('name'),
                'region' => collect($user->details->region)->get('name'),
            ];
        });
        return DataTables::of($users)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/mye-usahawan/admin-action/approve/{{$id}}">
            <i class="fa fa-check"></i>
        </a>  
        <a  class="btn btn-labeled btn-warning" type="button"  data-placement="top" title="TOLAK"  data-title="TOLAK"   data-toggle="modal" data-target="#confirm-delete" data-value="{{$fullName}},{{$nric}}" data-href="/mye-usahawan/admin-action/reject/{{$id}}">
            <i class="fa fa-remove"></i>
        </a>  
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" title="BATAL" data-title="BATAL"  data-toggle="modal" data-target="#confirm-delete" data-value="{{$fullName}},{{$nric}}" data-href="/mye-usahawan/admin-action/cancel/{{$id}}">
            <i class="fa fa-trash"></i>
        </a>
        ')->make(true);
    }


    // public function import() 
    // {
    //     // Excel::import(new UsersImport, 'users.xlsx');  
    //     Excel::import(new UsersImport, request()->file('your_file'));      

    //     return redirect('/home');
    //     // ->with('success', 'All good!');
    // }   

    public function listEvent($id)
    {
        // Ambil maklumat event attendance untuk user
        $eventAttendances = Event_attendance::where('user_id', $id)->with(['event', 'qr'])->get();

        // Map data untuk DataTables
        $events = $eventAttendances->map(function ($attendance) use ($id) {
            return [
                'id' => $attendance->event->_id,
                'name' => $attendance->event->name,
                'kategori' => ($attendance->event->category) ? $attendance->event->category->name : 'No Category',
                'sesi' => $attendance->qr->qr_session ?? 'N/A',
                'start_date' => $attendance->event->date_start->format('Y-m-d'),
                'year' => $attendance->event->date_start->format('Y'),
                'certificate' => route('certificate', ['event_id' => $attendance->event->_id]) . '?user_id=' . $id // Hantar user_id sebagai query string
            ];
        });

        // Return data kepada DataTables
        return DataTables::of($events)
            ->addIndexColumn()
            ->make(true);
    }

    public function listReportEvent($id)
    {
        // Ambil maklumat event attendance untuk user
        $eventAttendances = Event_attendance::where('user_id', $id)->with(['event', 'qr'])->get();

        // Map data untuk DataTables
        $events = $eventAttendances->map(function ($attendance) use ($id) {
            return [
                'id' => $attendance->event->_id,
                'name' => $attendance->event->name,
                'kategori' => ($attendance->event->category) ? $attendance->event->category->name : 'No Category',
                'sesi' => $attendance->qr->qr_session ?? 'N/A',
                'mod' => $attendance->event->event_mode ?? 'N/A',
                'start_date' => $attendance->event->date_start->format('Y-m-d'),
                'year' => $attendance->event->date_start->format('Y'),
                'yuran' => $attendance->event->fee ?? 'N/A',
            ];
        });

        // Return data kepada DataTables
        return DataTables::of($events)
            ->addIndexColumn()
            ->make(true);
    }
}
