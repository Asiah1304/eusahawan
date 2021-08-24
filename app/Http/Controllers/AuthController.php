<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
    }
    
    public function adminLogin()
    {
        return view('auth.loginAdmin');
    } 

    public function Login(Request $request)
    {
        $request->validate([
            'identity_card' => 'required',
            'password' => 'required',
            'roles' => 'required',
        ]);
   
        $credentials = $request->only('identity_card','roles', 'password');
        if (Auth::attempt($credentials)) {

            $status = User::accountStatus(Auth::id());

            if ($status['status_code'] == 0){
                $MainPage = User::dashboard($request->roles);
                return redirect()->intended($MainPage)
                            ->withSuccess('Signed in');
            }
            elseif ($status['status_code'] == 1){
                return redirect("dashboard_profile")->withSuccess($status['msg']);
            }
            else{ redirect('account-pending')->withSuccess($status['msg']);}
           
        }
  
        return redirect("login")->withSuccess('Login details are not valid');
    }

    public function registration()
    {
        return view('auth.signUp');
    }

    public function Register(Request $request)
    {  
        $request->validate([
            'name' => 'required',
            'identity_card' => 'required|numeric|min:12',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'phone' => 'required|numeric|size:11',
            'roles' => 'required',
        ]);
           
        $data = $request->all();
        $check = $this->create($data);
         
        return redirect("dashboard_profile")->withSuccess('You have signed-in');
    }

    public function forgotPassword()
    {
        return view('auth.forgotPassword');
    }

    public function dashboard()
    {
        if(Auth::check()){
            return view('dashboard');
        }
  
        return redirect("login")->withSuccess('You are not allowed to access');
    }
    

    public function signOut() {
        Session::flush();
        Auth::logout();
  
        return Redirect('login');
    }


    public function create(array $data)
    {
      return User::create([
        'name' => $data['name'],
        'identity_card' => $data['identity_card'],
        'roles' => $data['roles'],
        'phone' => $data['phone'],
        'email' => $data['email'],
        'status' => 1,
        'password' => Hash::make($data['password'])
      ]);
    } 
}
