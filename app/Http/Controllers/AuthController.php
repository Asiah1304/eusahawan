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
    public function Login(Request $request)
    {
        $request->validate([
            'nric' => 'required',
            'password' => 'required',
            'roles' => 'required',
        ]);

        $credentials = $request->only('nric','roles', 'password');

        if (Auth::attempt($credentials)) return redirect('dashboard');
        else return redirect("login")->withSuccess('Login details are not valid');
    }

    public function registration()
    {
        return view('auth.signUp');
    }

    public function Register(Request $request)
    {  
        $request->validate([
            'nric' => 'required|numeric',
            'email' => 'required|email',
            'roles' => 'required',
            'password' => 'min:6|required_with:confirmpassword|same:confirmpassword',
            'confirmpassword' => 'min:6',            
        ]);
           
        $data = $request->all();
        $check = $this->create($data);

        return redirect("profile");
    }

    public function forgotPassword()
    {
        return view('auth.forgotPassword');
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
            $roles = Auth::user()->roles;
            $pages = User::profile($roles);

            return view($pages)->withSuccess('You have signed-in');
        }
  
        return redirect("login")->withSuccess('You are not allowed to access');
    }
    

    public function signOut() {
        Session::flush();
        Auth::logout();
  
        return Redirect('login');
    }

    public function lockScreen() {
        return view('auth.lockScreen');
    }



    public function create(array $data)
    {
        $user = User::where([
            ['nric', '=', $data['nric']],
            ['roles', '=', $data['roles']],
         ])->first();

        if ($user ==null){
            $user = User::create([
                'nric' => $data['nric'],
                'email' => $data['email'],
                'roles' => $data['roles'],
                'isActive' => 1,
                'registerComplete' => 0,
                'password' => Hash::make($data['password'])
            ]);
            
            return Auth::login($user);
        }else{
            return redirect("sign-up")->withSuccess('User already Exist!');
        }
      
     
    } 
}
