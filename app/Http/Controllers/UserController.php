<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\User_roles as Roles;
use  App\Models\User;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    //

    public function __construct(){
        $this->middleware('auth.lock');

    }

    public function index()
    {
        return view('dashboard.homepage');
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

    public function profile()
    {
        if(Auth::check()){
            $user = Auth::user();
            
            return view('user.userProfile')->with('user',$user)->withSuccess('You have signed-in');
        }
  
        return redirect("login")->withSuccess('You are not allowed to access');
    } 
      
    public function userProfile(Request $request){

        $request->validate([
            'nric' => 'required',
            'address' => 'required'
        ]);

        return redirect("profile");

    }
   
}
