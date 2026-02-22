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
use ZipArchive;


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





    public function viewInstitution($id)
    {
        $user = Auth::user()->_id;
        $role = Auth::user()->role->name;

        $institutions = Institution_status::where('isApproved', 1)->get();

        //so that teacher cannot cross-access other school
        if ($role == "teacher") {
            $institution = Institution::where('_id', Auth::user()->institution_id)->first();
        }
        if (in_array($role, ["secretariat", "admin"])) {
            $institution = Institution::where('_id', $id)->first();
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
                'nophone' => 'required'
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
                    'isApproved' => 0,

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
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/mye-usahawan/institution/{{$id}}">
            <i class="fa fa-eye"></i>
        </a>
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="KEMASKINI" href="/mye-usahawan/update-institution/{{$id}}">
            <i class="fa fa-pencil-square-o"></i>
        </a>
        </div>')
            ->make(true);
    }



    /*public function listStudentTeacher($institution_id)
    {
        // Step 1: Fetch users from the User model where institution_id is the same and role is teacher
        $additionalUsers = User::where([
            'institution_id' => $institution_id,
            'isApproved' => 1,
            'registerComplete' => 1,
            'isBanned' => 0,
            'roles_id' => '68930ddf5af8ec7c7b0e96f3' // ID for the teacher role
            //'roles_id' => '617a07af5b8df0611c35c8b3' // ID for the teacher role
        ])->get();

        // Step 2: Fetch users from User_archive based on the role of the authenticated user
        $userArchiveUsers = collect();
        if (in_array(Auth::user()->role->name, ["teacher", "secretariat", "admin"])) {
            $userArchiveUsers = User_archive::with('user')
            ->where(['institution_id' => $institution_id])
            ->whereHas('user', function ($query) {
                $query->where(['isApproved' => 1, 'registerComplete' => 1, 'isBanned' => 0]);
            })
            ->get();
        }

        // Step 3: Process and filter the collection from User model
        $additionalUserCollection = $additionalUsers->map(function ($user) {
            return [
                'id' => $user->_id,
                'name' => strtoupper($user->details->fullName),
                'nric' => $user->nric,
                'role' => strtoupper($user->role->name),
                'year' => $user->year, // No year in User model
                'grade' => "N/A", // No grade in User model
                'state' => $user->details->state ? $user->details->state->name : "N/A",
                'region' => $user->details->region ? $user->details->region->name : "N/A",
                'postcode' => $user->details->postcode,
                'link' => in_array($user->role->name, ["teacher"]) ? "/mye-usahawan/teacher/{$user->_id}" : "/mye-usahawan/student/{$user->_id}",
            ];
        });

        // Step 4: Process and filter the collection from User_archive model
        $userArchiveCollection = $userArchiveUsers->map(function ($userarchive) {
            return [
                'id' => $userarchive->user_id,
                'name' => strtoupper($userarchive->user->details->fullName),
                'nric' => $userarchive->user->nric,
                'role' => strtoupper($userarchive->user->role->name),
                'year' => $userarchive->year ? $userarchive->year : "N/A",
                'grade' => $userarchive->grade ? $userarchive->grade->name : "N/A",
                'state' => $userarchive->user->details->state ? $userarchive->user->details->state->name : "N/A",
                'region' => $userarchive->user->details->region ? $userarchive->user->details->region->name : "N/A",
                'postcode' => $userarchive->user->details->postcode,
                'link' => in_array($userarchive->user->role->name, ["teacher"]) ? "/mye-usahawan/teacher/{$userarchive->user_id}" : "/mye-usahawan/student/{$userarchive->user_id}",
            ];
        });

        // Optionally, you can merge the two collections together
        $combinedCollection = $additionalUserCollection->merge($userArchiveCollection);

        // If you want to perform additional custom filtering or actions
        $finalCollection = $combinedCollection->map(function ($data) {
            // Custom link based on authenticated user
            if (Auth::user()->_id == $data['id']) {
                $data['link'] = "/account-setting";
            }
            if (in_array(Auth::user()->role->name, ['teacher']) && $data['role'] == "STUDENT") {
                $data['link'] = "/mye-usahawan/supervision-student/{$data['id']}";
            }

            return $data;
        })->filter();

        // Step 5: Return DataTables response
        return DataTables::of($finalCollection)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
            <a class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="{{$link}}">
                <i class="fa fa-eye"></i>
            </a>
        ')
            ->make(true);
    }*/

    public function listStudentTeacher($institution_id)
    {
        // Step 1: Fetch users from the User model where institution_id is the same and role is teacher
        $additionalUsers = User::where([
            'institution_id' => $institution_id,
            'isApproved' => 1,
            'registerComplete' => 1,
            'isBanned' => 0,
            'roles_id' => '68930ddf5af8ec7c7b0e96f3' // teacher role
        ])->get();

        // Step 2: Fetch users from User_archive based on the role of the authenticated user
        $userArchiveUsers = collect();
        if (in_array(Auth::user()->role->name, ["teacher", "secretariat", "admin"])) {
            $userArchiveUsers = User_archive::with('user')
                ->where(['institution_id' => $institution_id])
                ->whereHas('user', function ($query) {
                    $query->where([
                        'isApproved' => 1,
                        'registerComplete' => 1,
                        'isBanned' => 0
                    ]);
                })
                ->get();
        }

        // Step 3: Process and filter the collection from User model
        $additionalUserCollection = $additionalUsers->map(function ($user) {
            return [
                'id'       => $user->_id,
                'name'     => strtoupper($user->details->fullName),
                'nric'     => $user->nric,
                'role'     => strtoupper($user->role->name),
                'year'     => $user->year,
                'grade'    => "N/A",
                'state'    => $user->details->state ? $user->details->state->name : "N/A",
                'region'   => $user->details->region ? $user->details->region->name : "N/A",
                'postcode' => $user->details->postcode,
                'link'     => in_array($user->role->name, ["teacher"])
                    ? "/mye-usahawan/teacher/{$user->_id}"
                    : "/mye-usahawan/student/{$user->_id}",
            ];
        });

        // Step 4: Process and filter the collection from User_archive model
        $userArchiveCollection = $userArchiveUsers->map(function ($archive) {
            return [
                'id'       => $archive->user_id,
                'name'     => strtoupper($archive->user->details->fullName),
                'nric'     => $archive->user->nric,
                'role'     => strtoupper($archive->user->role->name),
                'year'     => $archive->year ?: "N/A",
                'grade'    => $archive->grade ? $archive->grade->name : "N/A",
                'state'    => $archive->user->details->state ? $archive->user->details->state->name : "N/A",
                'region'   => $archive->user->details->region ? $archive->user->details->region->name : "N/A",
                'postcode' => $archive->user->details->postcode,
                'link'     => in_array($archive->user->role->name, ["teacher"])
                    ? "/mye-usahawan/teacher/{$archive->user_id}"
                    : "/mye-usahawan/student/{$archive->user_id}",
            ];
        });

        // Step 5: Merge both collections & REMOVE duplicates by user ID
        $combinedCollection = $additionalUserCollection
            ->merge($userArchiveCollection)
            ->unique('id')     // <-- removes duplicate users
            ->values();        // reindex

        // Step 6: Final adjustments (for authenticated user)
        $finalCollection = $combinedCollection->map(function ($data) {

            // user checking own profile
            if (Auth::user()->_id == $data['id']) {
                $data['link'] = "/account-setting";
            }

            // teacher viewing student → change link
            if (in_array(Auth::user()->role->name, ['teacher']) && $data['role'] == "STUDENT") {
                $data['link'] = "/mye-usahawan/supervision-student/{$data['id']}";
            }

            return $data;
        });

        // Step 7: Return DataTables response
        return DataTables::of($finalCollection)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
                <a class="btn btn-labeled btn-info" type="button" 
                data-toggle="tooltip" data-placement="top" title="LIHAT" href="{{$link}}">
                    <i class="fa fa-eye"></i>
                </a>
            ')
            ->make(true);
    }

   /* public function listStudentTeacher(Request $request, $institution_id)
    {
        // Receive filter from AJAX (STUDENT / TEACHER)
        $category = $request->input('category');

        $teacherYear = $request->teacher_year;

        if ($teacherYear) {
            $query->whereYear('created_at', $teacherYear);
        }

        // Get Teacher users (static roles_id)
        $additionalUsers = User::where([
            'institution_id' => $institution_id,
            'isApproved' => 1,
            'registerComplete' => 1,
            'isBanned' => 0,
            'roles_id' => '68930ddf5af8ec7c7b0e96f3'
        ])->get();

        // Get archived users
        $userArchiveUsers = collect();
        if (in_array(Auth::user()->role->name, ["teacher", "secretariat", "admin"])) {
            $userArchiveUsers = User_archive::with('user')
                ->where(['institution_id' => $institution_id])
                ->whereHas('user', function ($query) {
                    $query->where([
                        'isApproved' => 1,
                        'registerComplete' => 1,
                        'isBanned' => 0
                    ]);
                })
                ->get();
        }

        // Process Teacher Users
        $additionalUserCollection = $additionalUsers->map(function ($user) {
            return [
                'id'       => $user->_id,
                'name'     => strtoupper($user->details->fullName),
                'nric'     => $user->nric,
                'role'     => strtoupper($user->role->name),
                'year'     => $user->year,
                'grade'    => "N/A",
                'state'    => $user->details->state ? $user->details->state->name : "N/A",
                'region'   => $user->details->region ? $user->details->region->name : "N/A",
                'postcode' => $user->details->postcode,
                'link'     => $user->role->name == "teacher"
                                ? "/mye-usahawan/teacher/{$user->_id}"
                                : "/mye-usahawan/student/{$user->_id}",
            ];
        });

        // Process Archive Users
        $userArchiveCollection = $userArchiveUsers->map(function ($archive) {
            return [
                'id'       => $archive->user_id,
                'name'     => strtoupper($archive->user->details->fullName),
                'nric'     => $archive->user->nric,
                'role'     => strtoupper($archive->user->role->name),
                'year'     => $archive->year ?: "N/A",
                'grade'    => $archive->grade ? $archive->grade->name : "N/A",
                'state'    => $archive->user->details->state ? $archive->user->details->state->name : "N/A",
                'region'   => $archive->user->details->region ? $archive->user->details->region->name : "N/A",
                'postcode' => $archive->user->details->postcode,
                'link'     => $archive->user->role->name == "teacher"
                                ? "/mye-usahawan/teacher/{$archive->user_id}"
                                : "/mye-usahawan/student/{$archive->user_id}",
            ];
        });

        // Merge both collections
        $combinedCollection = $additionalUserCollection
            ->merge($userArchiveCollection)
            ->unique('id')
            ->values();

        // 🔥 APPLY CATEGORY FILTER HERE (IMPORTANT)
        if (!empty($category)) {
            $combinedCollection = $combinedCollection->filter(function ($item) use ($category) {
                return strtoupper($item['role']) == strtoupper($category);
            })->values();
        }

        // Adjust links based on current user
        $finalCollection = $combinedCollection->map(function ($data) {

            if (Auth::user()->_id == $data['id']) {
                $data['link'] = "/account-setting";
            }

            if (in_array(Auth::user()->role->name, ['teacher']) && $data['role'] == "STUDENT") {
                $data['link'] = "/mye-usahawan/supervision-student/{$data['id']}";
            }

            return $data;
        });

        return DataTables::of($finalCollection)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
                <a class="btn btn-info" title="LIHAT" href="{{$link}}">
                    <i class="fa fa-eye"></i>
                </a>
            ')
            ->make(true);
    }*/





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
                    'region' => $user->user->details->region->name ?? 'TIADA DAERAH',
                ];
        })->filter();

        return DataTables::of($usercollection)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', function ($row) use ($role) {
            return '
            <a class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" 
               href="/mye-usahawan/supervision-' . $role . '/' . $row['id'] . '">
                <i class="fa fa-eye"></i>
            </a>
            <a class="btn btn-labeled btn-info" style="color:white" type="button" data-toggle="modal" 
               data-target="#update-profile" title="KEMASKINI" 
               data-fullname="' . $row['name'] . '" 
               data-year="' . $row['year'] . '"
               data-id="' . $row['id'] . '"
               data-grade="' . $row['grade'] . '">
                <i class="fa fa-plus-circle"></i>
            </a>';
        })
            ->make(true);
    }

    public function downloadSijil($id)
    {
        $institution = Institution::with('companies')->where('_id', $id)->first();

        // Get all teachers (role: teacher) from User_archive for the given company
        $company = $institution->companies->first();
        $teacherNames = User_archive::where('company_id', $company->id)
            ->whereHas('role', function ($query) {
                $query->where('name', 'teacher');
            })
            ->get()
            ->map(function ($teacher) {
                return strtoupper($teacher->user->details->fullName);
            })
            ->toArray();

        // Join teacher names with a comma or a line break
        $teacherNamesStr = implode(', ', $teacherNames);

        // Set placeholders and their values
        $placeholders = [
            '[NAMA_SYARIKAT]' => strtoupper($company->name ?? 'N/A'),
            '[NAMA_SEKOLAH]' => strtoupper($institution->name ?? 'No School Name'),
            '[NAMA_GURU_1]' => $teacherNamesStr ? strtoupper($teacherNamesStr) : 'N/A',
            '[TAHUN]' => $company->created_at ? strtoupper($company->created_at->format('Y')) : 'N/A',
        ];

        // Load the Word (.docx) template
        $templatePath = storage_path('app/SIJIL PENUBUHAN SYARIKAT 2019.docx');
        $tempFilePath = storage_path('app/temp_sijil.docx');

        // Make a copy of the original file to modify
        copy($templatePath, $tempFilePath);

        // Open the .docx as a zip archive
        $zip = new ZipArchive;
        if ($zip->open($tempFilePath) === TRUE) {
            // Extract the document.xml file
            $content = $zip->getFromName('word/document.xml');

            // Replace all placeholders in the content
            foreach ($placeholders as $placeholder => $value) {
                $content = str_replace($placeholder, $value, $content);
            }

            // Update the document.xml with the new content
            $zip->addFromString('word/document.xml', $content);
            $zip->close();
        } else {
            return response()->json(['error' => 'Could not open the template file.'], 500);
        }

        // Return the updated .docx file for download
        return response()->download($tempFilePath, 'Sijil_' . $institution->name . '.docx')->deleteFileAfterSend(true);
    }
}
