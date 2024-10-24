<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\User_details as UserDetail;
use App\Models\User_archive as UserArchive;
use App\Models\User_roles as Roles;
use Helmesvs\Notify\Facades\Notify;


class RegisterController extends Controller
{
    //

    public function Register(Request $request)
    {
        $request->validate([
            'nric' => 'required|numeric',
            'phoneNumber' => 'required|numeric',
            'email' => 'required|email',
            'roles' => 'required',
            'password' => 'min:6|required_with:confirmpassword|same:confirmpassword',
            'confirmpassword' => 'min:6',
        ]);

        $data = $request->all();
        $check = $this->create($data);


        if ($check) return redirect("verify-email/" . $check);
        else return redirect("sign-up");
    }

    public function registration()
    {
        $roles = Roles::select('_id as id', 'name')->where('name', 'entrepreneur')->get();
        return view('auth.signUp')->with('roles', $roles);
    }

    public function create(array $data)
    {
        $user = User::where([
            ['nric', '=', $data['nric']],
            ['roles_id', '=', $data['roles']],
        ])->first();

        $role = Roles::where('_id', $data['roles'])->first();
        if ($user == null) {
            if (in_array($role->name, ["entrepreneur", "secretariat"])) {
                $user = User::create([
                    'nric' => $data['nric'],
                    'email' => $data['email'],
                    'phoneNumber' => $data['phoneNumber'],
                    'roles_id' => $data['roles'],
                    'isActive' => 0,
                    'registerComplete' => 0,
                    'isApproved' => 0,
                    'isBanned' => 0,
                    'lockout_time' => 0,
                    'password' => Hash::make($data['password'])
                ]);
                Notify::success("BERJAYA TAMBAH PENGGUNA. SILA SAHKAN EMEL..", "BERJAYA", ["closeButton" => true]);
                return $user->_id;
            } else {
                Notify::error("PENDAFTARAN TIDAK BERJAYA!", "RALAT", ["closeButton" => true]);
                return false;
            }
        } else {
            Notify::error("PENGGUNA TELAH WUJUD!", "RALAT", ["closeButton" => true]);
            return false;
        }
    }


    public function registerAdmin(Request $request)
    {
        $request->validate([
            'nric' => 'required|numeric',
            'email' => 'required|email',
            'password' => 'min:6|required_with:confirmpassword|same:confirmpassword',
            'confirmpassword' => 'min:6',
        ]);

        $admin = Roles::select('_id as id',)->where('name', 'admin')->first();
        $user = User::where([
            'nric' => $request->nric,
            'email' => $request->email,
            'roles_id' => $admin['_id'],
        ])->first();

        if ($user == null) {
            $user = User::create([
                'nric' => $request->nric,
                'email' => $request->email,
                'roles_id' => $admin['_id'],
                'isActive' => 1,
                'registerComplete' => 1,
                'isApproved' => 1,
                'lockout_time' => 1,
                'isBanned' => 0,
                'password' => Hash::make($request->password)
            ]);
            return back()->withSucess('New Admin is Added!!');
        } else {
            return back()->with('errors', 'User already Exist!');
        }
    }




    public function registerTeacher(Request $request)
    {
        $request->validate([
            'nric' => 'required|numeric',
            'phoneNumber' => 'required|numeric',
            'email' => 'required|email',
            'fullName' => 'required',
            'institution_id' => 'required'

        ]);
        // 'password' => 'min:6|required_with:confirmpassword|same:confirmpassword',
        // 'confirmpassword' => 'min:6',    


        $data = $request->all();

        $teacher = Roles::where('name', 'teacher')->first();

        $user = User::where([
            ['nric', '=', $data['nric']],
            ['roles_id', '=', $teacher->_id],
        ])->first();

        if ($user == null) {
            $user = User::create([
                'nric' => $data['nric'],
                'email' => $data['email'],
                'roles_id' => $teacher->_id,
                'institution_id' => $data['institution_id'],
                'year' => (int)$data['year'],
                'phoneNumber' => $data['phoneNumber'],
                'isActive' => 0,
                'registerComplete' => 0,
                'isApproved' => 0,
                'isBanned' => 0,
                'lockout_time' => 0,
                // 'password' => Hash::make($data['password'])
            ]);

            UserDetail::create([
                'fullName' => strtoupper($data['fullName']),
                'user_id' => $user->_id,
                'address' => '',
                'state_id' => '',
                'region_id' => '',
                'postcode' => '',

            ]);

            UserArchive::create([
                'institution_id' => $data['institution_id'],
                'user_id' => $user->_id,
                'year' => (int)$data['year'],
                'roles_id' => $teacher->_id,

            ]);

            // Notify::success("Successfully create user. Email verification was sent.", "BERJAYA",["closeButton" => true]);
            return redirect("/verify-email/$user->_id");
            //  return redirect("/mye-usahawan/teachers");
        } else {
            Notify::error("PENGGUNA TELAH WUJUD!", "RALAT", ["closeButton" => true]);
            return redirect("/mye-usahawan/teachers");
        }
    }

    public function registerStudent(Request $request)
    {
        $request->validate([
            'nric' => 'required|numeric|min:12',
            'fullName' => 'required',
            'grade_id' => 'required',
            'address' => 'required',
            'year' => 'required',
            'state_id' => 'required',
            'region_id' => 'required',
            'postcode' => 'required|numeric',
        ]);

        $data = $request->all();

        $student = Roles::where('name', 'student')->first();
        $user_auth = Auth::user();

        $user = User::where([
            ['nric', '=', $data['nric']],
            ['roles_id', '=', $student->_id],
        ])->first();

        if ($user == null) {
            $user = User::create([
                'nric' => $data['nric'],
                'roles_id' => $student->_id,
                'grade_id' => $data['grade_id'],
                'year' => (int)$data['year'],
                'institution_id' => $user_auth->institution->_id,
                'phoneNumber' => $data['phoneNumber'],
                'email' => $data['email'],
                'isActive' => 1,
                'registerComplete' => 1,
                'isApproved' => 1,
                'isBanned' => 0,
                'lockout_time' => 0,
                // 'password' => Hash::make($data['password'])
            ]);

            UserDetail::create([
                'fullName' => strtoupper($data['fullName']),
                'user_id' => $user->_id,
                'address' => strtoupper($data['address']),
                'state_id' => $data['state_id'],
                'region_id' => $data['region_id'],
                'postcode' => $data['postcode'],
            ]);

            UserArchive::create([
                'institution_id' => $user_auth->institution->_id,
                'user_id' => $user->_id,
                'year' => (int)$data['year'],
                'roles_id' => $student->_id,
                'grade_id' => $data['grade_id'],
            ]);

            Notify::success("BERJAYA TAMBAH PENGGUNA", "BERJAYA", ["closeButton" => true]);
            return redirect("/mye-usahawan/supervisor-user/student");
        } else {
            Notify::error("PENGGUNA TELAH WUJUD!", "RALAT", ["closeButton" => true]);
            return redirect("/mye-usahawan/supervisor-user/student");
        }
    }

    public function upgradeStudent(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:users,_id', // Ensure the user exists
            'year' => 'required|numeric',
            'grade_id' => 'required|exists:grades,_id',
        ]);

        $data = $request->all();
        $currentYear = now()->year; // Get the current year

        // Find the student by ID
        $user = User::find($data['id']);

        if ($user) {
            // Check if the provided year is not earlier than the current year
            if ((int)$data['year'] < $currentYear) {
                // Create a new UserArchive record regardless of whether the user was updated
                UserArchive::create([
                    'institution_id' => $user->institution_id,
                    'user_id' => $user->_id,
                    'year' => (int)$data['year'],
                    'roles_id' => $user->roles_id,
                    'grade_id' => $data['grade_id'],
                ]);
                Notify::success("BERJAYA TAMBAH REKOD PELAJAR!", "BERJAYA", ["closeButton" => true]);
            } else {
                // Check if the year needs updating
                if ($user->year != (int)$data['year']) {
                    // Update the user's year and grade
                    $user->year = (int)$data['year'];
                    $user->grade_id = $data['grade_id'];
                    $user->save();

                    // Create a new UserArchive record regardless of whether the user was updated
                    UserArchive::create([
                        'institution_id' => $user->institution_id,
                        'user_id' => $user->_id,
                        'year' => (int)$data['year'],
                        'roles_id' => $user->roles_id,
                        'grade_id' => $data['grade_id'],
                    ]);

                    Notify::success("BERJAYA KEMASKINI PENGGUNA", "BERJAYA", ["closeButton" => true]);
                } else {
                    Notify::info("TAHUN SAMA, MAKLUMAT PENGGUNA TIDAK DIKEMASKINI", "INFO", ["closeButton" => true]);
                }
            }

            return redirect("/mye-usahawan/supervisor-user/student");
        } else {
            Notify::error("PENGGUNA TIDAK DITEMUI!", "RALAT", ["closeButton" => true]);
            return redirect("/mye-usahawan/supervisor-user/student");
        }
    }

    public function registerSecreteriat(Request $request)
    {
        $request->validate(['password' => 'min:6|required_with:confirmpassword|same:confirmpassword']);
        $secreteriat = $request->validate([
            'nric' => 'required|numeric',
            'email' => 'required|email',
        ]);

        $secreteriat_details = $request->validate([
            'fullName' => 'required',
            'phoneNumber' => 'required',
        ]);

        if (!User::where(['nric' => $request->nric, 'roles_id' => "617a07af5b8df0611c35c8b6"])->first()) {
            $user = User::create([
                'nric' => $request->nric,
                'email' => $request->email,
                'roles_id' => "617a07af5b8df0611c35c8b6",
                'isActive' => 1,
                'registerComplete' => 1,
                'isApproved' => 1,
                'lockout_time' => 1,
                'password' => Hash::make($request->password)
            ]);
            UserDetail::create(array_merge(['user_id' => $user['_id']], $secreteriat_details));

            return redirect("/verify-email/$user->_id");
        } else {
            Notify::error("PENGGUNA TELAH WUJUD!", "RALAT", ["closeButton" => true]);
            return redirect("/mye-usahawan/secretariats");
        }

        // $request->validate([
        //     'nric' => 'required|numeric',
        //     'phoneNumber' => 'required|numeric',
        //     'email' => 'required|email',
        //     'password' => 'min:6|required_with:confirmpassword|same:confirmpassword',
        //     'confirmpassword' => 'min:6',
        // ]);

        // $data = $request->all();

        // $user = User::where([
        //     ['nric', '=', $data['nric']],
        //     ['roles_id', '=', "617a07af5b8df0611c35c8b6"],
        // ])->first();

        // $role = Roles::where('_id', '617a07af5b8df0611c35c8b6')->first();
        // if ($user == null) {
        //     $user = User::create([
        //         'nric' => $data['nric'],
        //         'email' => $data['email'],
        //         'phoneNumber' => $data['phoneNumber'],
        //         'roles_id' => "617a07af5b8df0611c35c8b6",
        //         'isActive' => 0,
        //         'registerComplete' => 0,
        //         'isApproved' => 1,
        //         'isBanned' => 0,
        //         'lockout_time' => 0
        //     ]);

        //     return redirect("/verify-email/$user->_id");
        // } else {
        //     Notify::error("User already exist!", "RALAT", ["closeButton" => true]);
        //     return redirect("/mye-usahawan/secretariats");
        // }
    }


    // public function registrationTeacher()
    // {
    //     $role = Roles::select('_id as id', 'name')->where('name', '<>', 'teacher')->get();
    //     return view('eusahawan.user.register-teacher')->with('role',$role);
    // }


}
