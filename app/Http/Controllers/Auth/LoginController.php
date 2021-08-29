<?php

namespace App\Http\Controllers\Auth;


use Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
// use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\User_roles as Roles;

use App\Models\User;



class LoginController extends Controller
{
    //
    // use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';
    public function __construct()
    {
        $this->middleware('guest')->except([
            'logout',
            'locked',
            'unlock'
        ]);
    }

    public function index(){
        $roles = Roles::select('_id as id', 'name')->where('name', '<>', 'admin')->get();
        return view('auth.login')->with('roles',$roles);;
    }

    public function Login(Request $request)
    {
        $request->validate([
            'nric' => 'required',
            'password' => 'required',
            'roles' => 'required',
        ]);

        $credentials = $request->only('nric','roles', 'password');
        $credentials['roles_id']= $credentials['roles'];
        unset($credentials['roles']);
        if (Auth::attempt($credentials)) return redirect('dashboard');
        else return redirect("login")->withSuccess('Login details are not valid');
    }

    public function adminLogin()
    {
        return view('auth.loginAdmin');
    } 
    
    public function LoginAdmin(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        $credentials['roles'] ='admin';

        if (Auth::attempt($credentials)) return redirect('dashboard');
        else return redirect("login")->withSuccess('Login details are not valid');
    }

    public function locked(){

        if(!session('lock-expires-at')){
            return redirect('/');
        }
    
        if(session('lock-expires-at') > now()){
            return redirect('/');
        }
    
        return view('auth.lockScreen');
    }

    public function unlock(Request $request){

        $check = Hash::check($request->input('password'), $request->user()->password);
        if(!$check){
            return redirect()->route('login.locked')->withErrors([
                'Your password does not match your profile.'
            ]);
        }
        session(['lock-expires-at' => now()->addMinutes($request->user()->getLockoutTime())]);

        return redirect('/');
    }
}
