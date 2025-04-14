<?php

namespace App\Http\Controllers\Auth;


use Hash;
use Session;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
// use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\User_roles as Roles;
use App\Models\User;
use Helmesvs\Notify\Facades\Notify;

class LoginController extends Controller
{
    //
    // use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function index()
    {

        $roles = Roles::select('_id as id', 'name')->where([['name', '<>', 'admin'], ['name', '<>', 'student']])->get();
        return view('auth.login')->with('roles', $roles);;
    }

    public function Login(Request $request)
    {


        $request->validate([
            'nric' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('nric', 'password');

        $user_login = User::where('nric', $request->nric)->get();

        // info($user_login);

        if (count($user_login) == 1) {
            if (Auth::validate($credentials)) {

                $user = Auth::getLastAttempted();
                $credentials['roles_id'] = $user->role->_id;
                if ($user->isActive) {
                    Auth::attempt($credentials);
                    Notify::success("BERJAYA LOG MASUK.", "BERJAYA", ["closeButton" => true]);
                    return redirect('home');
                } else if (!($user->isActive)) {
                    return redirect('/verify-email/' . $user->_id);
                }
            }
        } elseif (count($user_login) > 1) {

            if (Auth::validate($credentials)) {

                $roles = [];
                foreach ($user_login as $usr) {
                    $roles[] = $usr->roles_id;
                }
                $roless = Roles::whereIn('_id', $roles)->get();
                return view('auth.chooseAccount')->with('roles', $roless)->with('nric', $request->nric)->with('password', $request->password);
            }
            Notify::error("EMEL DAN KATA LALUAN TIDAK SAH.", "RALAT", ["closeButton" => true]);
            return redirect("login");
        }

        Notify::error("EMEL DAN KATA LALUAN TIDAK SAH.", "RALAT", ["closeButton" => true]);
        return redirect("login");
    }


    public function chooseAccountPost(Request $request)
    {

        $request->validate([
            'nric' => 'required',
            'password' => 'required',
            'roles' => 'required'
        ]);

        $request->merge(['roles_id' => $request->roles]);

        $credentials = $request->only('nric', 'roles_id', 'password');


        if (Auth::validate($credentials)) {
            $user = Auth::getLastAttempted();

            if ($user->isActive) {
                Auth::attempt($credentials);
                Notify::success("BERJAYA LOG MASUK.", "BERJAYA", ["closeButton" => true]);
                return redirect('home');
            } else if (!($user->isActive)) {
                return redirect('/verify-email/' . $user->_id);
            }
        }

        Notify::error("EMEL DAN KATA LALUAN TIDAK SAH.", "RALAT", ["closeButton" => true]);
        return redirect("login");
    }


    public function firstloginindex()
    {

        return view('auth.firstLogin');
    }



    public function firstLogin(Request $request)
    {

        $request->validate([
            'nric' => 'required',
            'password' => 'required',
        ]);

        $users = User::where('nric', '=', $request->nric)->get();
        if (count($users) == 1) {
            $user = User::where('nric', '=', $request->nric)->first();
            $role = $user->roles_id;


            if (!$user->password) {
                $password = $user->update([
                    'password' => Hash::make($request->password),
                    'isApproved' => 0
                ]);


                $request->merge(['roles_id' => $role]);
                $credentials = $request->only('nric', 'roles_id', 'password');

                if (Auth::validate($credentials)) {
                    $user = Auth::getLastAttempted();
                    if ($user->isActive) {
                        Auth::attempt($credentials);
                        Notify::success("BERJAYA LOG MASUK.", "BERJAYA", ["closeButton" => true]);
                        return redirect('home');
                    } else if (!($user->isActive)) {
                        return redirect('/verify-email/' . $user->_id);
                    }
                } else {
                    Notify::error("EMEL DAN KATA LALUAN TIDAK SAH.", "RALAT", ["closeButton" => true]);
                    return redirect()->back();
                }
            } else {
                Notify::error("ANDA SUDAH MEMPUNYAI AKAUN. SILA LOG MASUK!", "RALAT", ["closeButton" => true]);
                return redirect('/login');
            }
        } elseif (count($users) > 1) {

            Notify::error("ANDA SUDAH MEMPUNYAI AKAUN. SILA LOG MASUK!", "RALAT", ["closeButton" => true]);
            return redirect("login");
        }
    }
    public function adminLogin()
    {
        return view('auth.loginAdmin');
    }

    public function LoginAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);


        $credentials = $request->only('email', 'password');
        $credentials['roles_id'] = Roles::select('_id')->where('name', 'admin')->first()['id'];

        if (Auth::attempt($credentials)) {
            Notify::success("BERJAYA LOG MASUK", "BERJAYA", ["closeButton" => true]);
            if (!Auth::User()->registerComplete) {
                return redirect('profile');
            } else return redirect('home');
        }
        Notify::error("EMEL DAN KATA LALUAN TIDAK SAH.", "RALAT", ["closeButton" => true]);
        return redirect("login");
    }
}
