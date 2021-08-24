<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use App\Models\User_roles as Roles;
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
            'identityCard' => 'required',
            'password' => 'required',
            'roles' => 'required',
        ]);
   
        $credentials = $request->only('identityCard','roles', 'password');
        if (Auth::attempt($credentials)) {

            $status = Roles::accountstatus(Auth::id());
            
            if($status){
                $MainPage = Roles::dashboard($request->roles);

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
            'identityCard' => 'required|numeric|min:12',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'roles' => 'required',
        ]);
           
        $data = $request->all();
        $check = $this->create($data);
         
        return redirect("dashboard_profile")->withSuccess('You have signed-in');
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
        'identityCard' => $data['identityCard'],
        'password' => Hash::make($data['password'])
      ]);

      return  Roles::create([
        'user_id' => $user->id,
        'email' => $data['email'],
        'roles' => $data['roles'],
      ]);

      
    } 
}
