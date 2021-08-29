<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\User_roles as Roles;

class AuthController extends Controller
{
    public function __construct()
    {
       
    }
    //
    public function index()
    {
        $roles = Roles::select('_id as id', 'name')->where('name', '<>', 'admin')->get();
        return view('auth.login')->with('roles',$roles);;
    }

    public function dashboard(){
        if (Auth::check()){
            $status = Auth::user()->registerComplete;
            if (!$status) return redirect('account-pending')->withSuccess('Pending Approval from Admin');

            $dashboard = User::dashboard(Auth::user()->roles);
            return redirect()->intended($dashboard)
                        ->withSuccess('Signed in');
        }        
       
    }

    public function signOut(Request $request) {
        Auth::logout();
        Session::flush();       
        return redirect('login');
    }

    public function lockScreen() {
        return view('auth.lockScreen');
    }
   

    public function profile()
    {
        if(Auth::check()){
            $user = Auth::user();
            
            return view('user.userProfile')->with('user',$user)->withSuccess('You have signed-in');
        }
  
        return redirect("login")->withSuccess('You are not allowed to access');
    }

    
}
