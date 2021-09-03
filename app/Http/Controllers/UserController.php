<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\User_roles as Roles;
use  App\Models\User;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class UserController extends Controller
{
    //

    public function __construct(){
        $this->middleware('auth.lock');

    }

  

    public function index(){
        if (Auth::check()){
            $status = Auth::user()->registerComplete;
            if (!$status) return redirect('account-pending')->withSuccess('Pending Approval from Admin');
            return view('dashboard.homepage')
                        ->withSuccess('Signed in');
        }        
       
    }

    public function profile()
    {
        if(Auth::check()){

            $user = Auth::User();

            $collection = collect($user);
            $collection= $collection->merge(collect([
                'role' => $user->role->name
            ]));
            $collection = $collection->merge(collect($user->details)->map(function($details){
                return $details;
            }));
            
            return view('user.userProfile')->with('user',$collection)->withSuccess('You have signed-in');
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

    public function updateProfile(Request $request){
        return $request->all();
    }

    public function userDetail($id){
        $user = User::findOrFail($id);
        return view('eusahawan.user.detail')->with('user',$user);
    }


    public function getUser($category){
        //TODO: Only admin can access
        $users=User::whereHas('role', function ($q) use ($category){
            $q->where('name','=',$category);
        })->with(['role','details'])->get();

        return $users;


        return DataTables::of( $users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action','
        <a  class="btn btn-labeled btn-primary" type="button" data-toggle="tooltip" data-placement="top" title="View" href="/mye-usahawan/user/{{$_id}}">
            <i class="fa fa-eye"></i>
        </a>')
        ->make(true);
    }
   
}
