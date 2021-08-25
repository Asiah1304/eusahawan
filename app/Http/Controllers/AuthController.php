<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
// use Session;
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
            'nric' => 'required',
            'password' => 'required',
            'roles' => 'required',
        ]);
        return $request->all();
        $credentials = $request->only('NRIC','roles', 'password');
        if (Auth::attempt($credentials)) {

            $status = User::accountstatus(Auth::id());
            
            if($status){
                $MainPage = User::dashboard($request->roles);

                return redirect()->intended($MainPage)
                            ->withSuccess('Signed in');
            }else {redirect('account-pending')->withSuccess('Pending Approval from Admin');}
           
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
            'NRIC' => 'required|numeric|min:12',
            'email' => 'required|email',
            'password' => 'required|min:6',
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
      $user = User::create([
        'name' => $data['name'],
        'NRIC' => $data['NRIC'],
        'password' => Hash::make($data['password'])
      ]);

      return  User::create([
        'user_id' => $user->id,
        'email' => $data['email'],
        'roles' => $data['roles'],
      ]);

      
    } 
}
