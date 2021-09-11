<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use  App\Models\User_roles as Roles;
use  App\Models\User_details as UserDetails;
use  App\Models\User_occupation as Occupation;
use  App\Models\User;
use  App\Models\State;
use  App\Models\Region;
use App\Models\Institution_status;
use  App\Models\Document_upload as Upload;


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
            $user =Auth::User();
            $usercollection = User::getUser($user);
            $instcollection = Institution_status::where('isApproved',1)->get();
            //check if users did upload nric before
            $nric_pdf = Upload::retrieve_file('users',$user->_id)->first();

            return view('user.userProfile')->with('user',$usercollection)
                                            ->with('states',State::get())
                                            ->with('nric_file',collect($nric_pdf))
                                            ->with('institutions', $instcollection)
                                            ->withSuccess('You have signed-in');
        }
        return redirect("login")->withSuccess('You are not allowed to access');
    } 


    public function updateProfile(Request $request, $id){

       $data =$request->validate([
        'fullName' => 'required',
        'phoneNumber' => 'required',
        'dateofbirth' => 'required',
        'address' => 'required',
        'state_id' => 'required',
        'region_id' => 'required',
        'postcode' => 'required',
    ]);

    $results = User::updateUser($request,$id);
    return redirect()->back(); 
    }


    public function getRegion(Request $request){

        $region = Region::where('state_id', $request->state_id)->get();
        return $region;
    }

    public function userDetail($id){
        
        $user = User::findOrFail($id);
        $collection = collect($user);
        $collection= $collection->merge(collect([
            'role' => $user->role->name
        ]));
        $collection = $collection->merge(collect($user->details)->map(function($details){
            return $details;
        }));
        $collection = $collection->merge(collect($user->occupation)->map(function($occupation){
            return $occupation;
        }));

        //check if users did upload nric before
        $nric_pdf = Upload::retrieve_file('users',$user->_id)->first();

        return view('eusahawan.user.detail')->with('user',$collection)
                                            ->with('states',State::get())
                                            ->with('nric_file',collect($nric_pdf));
    }



   
}
