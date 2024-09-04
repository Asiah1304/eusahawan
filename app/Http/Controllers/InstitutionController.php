<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\State;
use  App\Models\Region;
use  App\Models\User;
use  App\Models\User_archive;
use  App\Models\Supervision;
use  App\Models\Grade;
use  App\Models\Institution;
use  App\Models\Institution_status;
use Illuminate\Support\Facades\Auth;
use Helmesvs\Notify\Facades\Notify;
use Yajra\DataTables\Facades\DataTables;



class InstitutionController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth.lock');
    }

    public function index()
    {
        return view('eusahawan.institution.institution-active');
    }

    public function viewListInstitution()
    {
        $user = Auth::user()->_id;

        $institutions = Institution_status::where('isApproved', 1)->get();

        $institution = Institution::where('_id', Auth::user()->institution_id)->first();

        if ($institution) {
            return view('eusahawan.institution.view-list-institution')
                ->with('institution', $institution)
                ->with('institutions', $institutions);
        }

        $institution = Institution::whereHas('status', function ($q) use ($user) {
            $q->where('created_by', $user);
        })->first();

        if ($institution) {
            return view('eusahawan.institution.view-list-institution')
                ->with('institution', $institution)
                ->with('institutions', $institutions);
        }

        return view('eusahawan.institution.view-list-institution')
            ->with('institution', [])
            ->with('institutions', $institutions);
    }


    public function myInstitution($institution_name)
    {
        $user = Auth::user()->_id;
        $role = Auth::user()->role->name;
        $institution = Institution::where('name', $institution_name)->first();

        $institutions = Institution_status::where('isApproved', 1)->get();

        //so that teacher cannot cross-access other school
        if ($role == "teacher") {
            $institution = Institution::where('_id', Auth::user()->institution_id)->first();
        }
        if ($role == "secretariat") {
            $institution = Institution::where('name', $institution_name)->first();
        }

        if ($institution) {
            return view('eusahawan.institution.my-institution')
                ->with('institution', $institution)
                ->with('institutions', $institutions);
        }

        $institution = Institution::whereHas('status', function ($q) use ($user) {
            $q->where('created_by', $user);
        })->first();

        if ($institution) {
            return view('eusahawan.institution.my-institution')
                ->with('institution', $institution)
                ->with('institutions', $institutions);
        }



        return view('eusahawan.institution.my-institution')
            ->with('institution', [])
            ->with('institutions', $institutions);
    }


    public function registerInstitution()
    {
        return view('eusahawan.institution.register-institution')->with('states', State::get());
    }





    public function viewInstitution($institution_name)
    {
        $user = Auth::user()->_id;
        $role = Auth::user()->role->name;

        $institutions = Institution_status::where('isApproved', 1)->get();

        //so that teacher cannot cross-access other school
        if ($role == "teacher") {
            $institution = Institution::where('_id', Auth::user()->institution_id)->first();
        }
        if (in_array($role, ["secretariat", "admin"])) {
            $institution = Institution::where('name', $institution_name)->first();
        }


        if ($institution) {
            return view('eusahawan.institution.view-institution')->with('states', State::get())
                ->with('institution', $institution)
                ->with('institutions', $institutions);
        }

        $institution = Institution::whereHas('status', function ($q) use ($user) {
            $q->where('created_by', $user);
        })->first();

        if (empty($institution)) abort(404);

        if ($institution) {
            return view('eusahawan.institution.view-institution')
                ->with('institution', $institution)
                ->with('institutions', $institutions)
                ->with('states', State::get());
        }

        if (empty($institution)) abort(404);

        return view('eusahawan.institution.view-institution')->with('states', State::get())
            ->with('institution', [])
            ->with('institutions', $institutions);
    }

    public function updateInstitution(Request $request, $id)
    {

        if ($request->post()) {
            $validatedData = $request->validate([
                'name' => 'required',
                'address' => 'required',
                'type' => 'required',
                'state_id' => 'required',
                'region_id' => 'required',
                'postcode' => 'required',
            ]);

            Institution::where('_id', $id)->update($validatedData);
            Institution_status::where('institution_id', $id)->update(['isApproved' => 0]);
            Notify::success("BERJAYA MENGEMASKINI MAKLUMAT SEKOLAH.", "BERJAYA", ["closeButton" => true]);
            return view('eusahawan.institution.view-institution')->with('states', State::get())->with('institution', Institution::where('_id', $id)->first());
        }
        $institution = Institution::where('_id', $id)->first();

        if (empty($institution)) abort(404);

        return view('eusahawan.institution.update-institution')->with('states', State::get())->with('institution', $institution);
    }

    public function createInstitution(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'type' => 'required',
            'state_id' => 'required',
            'region_id' => 'required',
            'postcode' => 'required',
            'nophone' => 'required'
        ]);

        $check_name = Institution::where('name', $request->name)->where('region_id', $request->region_id)->get();
        if (count($check_name) != 0) {
            Notify::error("SEKOLAH DENGAN NAMA YANG SAMA TELAH DIDAFTARKAN.", "AMARAN", ["closeButton" => true]);
            return redirect('/mye-usahawan/register-institution');
        } else {
            $insert = Institution::create($validatedData);

            if ($insert) {
                $institution_id = $insert['_id'];
                Institution_status::create([
                    'institution_id' => $institution_id,
                    'created_by' => Auth::id(),
                    'isApproved' => 1,

                ]);

                Notify::success("BERJAYA MENDAFTAR SEKOLAH.", "BERJAYA", ["closeButton" => true]);
                return redirect('/mye-usahawan/view-list-institution')->with('institution', $insert);
            }
        }
    }

    public function listInstitution()
    {
        $institutions = Institution_status::where('isApproved', 1)->orderBy('created_at', 'desc')->get();

        $institutecollection = collect($institutions);
        $institutions = $institutecollection->map(function ($institute) use ($institutecollection) {
            $data =
                [
                    'id' => $institute->institution->_id,
                    'name' => strtoupper($institute->institution->name),
                    'type' => $institute->institution->type,
                    'createdBy' => $institute->user->details->fullName,
                    'postcode' => $institute->institution->postcode,
                    'state' => collect($institute->institution->state)->get('name'),
                    'region' => collect($institute->institution->region)->get('name')
                ];
            return $data;
        });

        return DataTables::of($institutions)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        <div>
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/mye-usahawan/institution/{{$name}}">
            <i class="fa fa-eye"></i>
        </a>
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="KEMASKINI" href="/mye-usahawan/update-institution/{{$id}}">
            <i class="fa fa-pencil-square-o"></i>
        </a>
        </div>')
            ->make(true);
    }



    public function listStudentTeacher($institution_id)
    {
        $institudeUser = collect();

        // Fetching users from User_archive based on the role of the authenticated user
        if (in_array(Auth::user()->role->name, ["teacher"])) {
            $institudeUser = $institudeUser->merge(
                User_archive::with('user')
                    ->where(['institution_id' => $institution_id])
                    ->whereHas('user', function ($query) {
                        $query->where(['isApproved' => 1, 'registerComplete' => 1, 'isBanned' => 0]);
                    })
                    ->get()
            );
        }

        if (in_array(Auth::user()->role->name, ["secretariat", "admin"])) {
            $institudeUser = $institudeUser->merge(
                User_archive::with('user')
                    ->where(['institution_id' => $institution_id])
                    ->whereHas('user', function ($query) {
                        $query->where(['isApproved' => 1, 'registerComplete' => 1, 'isBanned' => 0]);
                    })
                    ->get()
            );
        }

        // Adding users from the User model where institution_id is the same and role is teacher
        $additionalUsers = User::where([
            'institution_id' => $institution_id,
            'isApproved' => 1,
            'registerComplete' => 1,
            'isBanned' => 0,
            'roles_id' => '617a07af5b8df0611c35c8b3' // ID for the teacher role
        ])->get();

        $institudeUser = $institudeUser->merge($additionalUsers);

        // Processing and filtering the collection for DataTables
        $usercollection = $institudeUser->map(function ($userarchive) {

            if (get_class($userarchive) === 'App\Models\User_archive') {
                // User_archive data
                $data = [
                        'id' => $userarchive->_id,
                        'name' => strtoupper($userarchive->user->details->fullName),
                        'nric' => $userarchive->user->nric,
                        'role' => strtoupper($userarchive->user->role->name),
                        'year' => $userarchive->year ? $userarchive->year : "N/A",
                        'grade' => $userarchive->grade ? $userarchive->grade->name : "N/A",
                        'state' => $userarchive->user->details->state ? $userarchive->user->details->state->name : "N/A",
                        'region' => $userarchive->user->details->region ? $userarchive->user->details->region->name : "N/A",
                        'link' => in_array($userarchive->user->role->name, ["teacher"]) ? "/mye-usahawan/teacher/{$userarchive->user_id}" : "/mye-usahawan/student/{$userarchive->user_id}",
                    ];
            } elseif (get_class($userarchive) === 'App\Models\User') {
                // User data
                $data = [
                        'id' => $userarchive->_id,
                        'name' => strtoupper($userarchive->details->fullName),
                        'nric' => $userarchive->nric,
                        'role' => strtoupper($userarchive->role->name),
                        'year' => "N/A",
                        'grade' => "N/A",
                        'state' => $userarchive->details->state ? $userarchive->details->state->name : "N/A",
                        'region' => $userarchive->details->region ? $userarchive->details->region->name : "N/A",
                        'link' => in_array($userarchive->role->name, ["teacher"]) ? "/mye-usahawan/teacher/{$userarchive->_id}" : "/mye-usahawan/student/{$userarchive->_id}",
                    ];
            }

            // Custom link based on authenticated user
            if (Auth::user()->_id == $userarchive->user_id) {
                $data['link'] = "/account-setting";
            }
            if (in_array(Auth::user()->role->name, ['teacher']) && $userarchive->role->name == "student") {
                $data['link'] = "/mye-usahawan/supervision-student/{$userarchive->user_id}";
            }

            return $data;
        })->filter();

        // Return DataTables response
        return DataTables::of($usercollection)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
            <a class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="{{$link}}">
                <i class="fa fa-eye"></i>
            </a>
        ')
            ->make(true);
    }


    #********************** Supervisor***********************#
    public function viewSupervisor($role)
    {
        if (!in_array($role, ['student', 'entrepreneur'])) {
            Notify::error("TINDAKAN TIDAK SAH.", "GAGAL", ["closeButton" => true]);
            return redirect('/home')->withErrors('Unrecognize Action Method.');
        }
        $states = State::get();
        $grades = Grade::get();
        return view('eusahawan.supervisor.' . $role)->with('grades', $grades)->with('states', $states);
    }


    // public function listSupervisor($role){
    //     if(!in_array($role,['student','entrepreneur'])){
    //         Notify::error("TINDAKAN TIDAK SAH.", "GAGAL",["closeButton" => true]);
    //         return redirect('/home')->withErrors('Unrecognize Action Method.');
    //     }
    //     $supervision = collect(Supervision::where('mentor_id', Auth::id())->get());

    //     $usercollection = $supervision->map(function($user) use ($role){
    //         if($user->mentee->role->name == $role)  
    //             return [
    //                 'id' => $user->mentee->_id,
    //                 'name' => strtoupper($user->mentee->details->fullName),
    //                 'nric' => $user->mentee->nric,
    //                 'phone' => $user->mentee->details->phoneNumber,
    //                 'email' => $user->mentee->email,   
    //                 'state' => $user->mentee->details->state->name,
    //                 'region' => $user->mentee->details->region->name,
    //             ];

    //     })->filter();

    //     return DataTables::of($usercollection)
    //     ->escapeColumns([])
    //     ->addIndexColumn()
    //     ->addColumn('action','
    //     <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/mye-usahawan/supervision-'.$role.'/{{$id}}">
    //         <i class="fa fa-eye"></i>
    //     </a>
    //     ')
    //     ->make(true);

    // }


    public function upgradeYear(Request $request, $id)
    {
        $user = User_archive::where('user_id', $id)->get();
    }


    public function listSupervisor($role)
    {
        if (!in_array($role, ['student', 'entrepreneur'])) {
            Notify::error("TINDAKAN TIDAK SAH.", "GAGAL", ["closeButton" => true]);
            return redirect('/home')->withErrors('TINDAKAN TIDAK SAH.');
        }

        // $supervision = collect(User::where('institution_id', Auth::user()->institution->_id)->whereNotIn('isBanned', [1])->get());
        $supervision = User_archive::with('user')->where(['institution_id' => Auth::user()->institution->_id])
            ->whereHas('user', function ($query) {
                $query->where(['isApproved' => 1, 'registerComplete' => 1, 'isBanned' => 0]);
            })
            ->get();

        $usercollection = $supervision->map(function ($user) use ($role) {
            if ($user->role->name == $role)
                return [
                    'id' => $user->user->_id,
                    'name' => strtoupper($user->user->details->fullName),
                    'nric' => $user->user->nric,
                    'year' => $user->year,
                    'grade' => $user->grade->name,
                    'state' => $user->user->details->state->name,
                    'region' => $user->user->details->region->name,
                ];
        })->filter();

        return DataTables::of($usercollection)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/mye-usahawan/supervision-' . $role . '/{{$id}}">
            <i class="fa fa-eye"></i>
        </a>
        <a  class="btn btn-labeled btn-info" style="color:white" type="button" data-toggle="modal" id="update" data-target="#update-profile" title="KEMASKINI">
            <i class="fa fa-plus-circle"></i>
        </a>
        ')
            ->make(true);
    }
}
