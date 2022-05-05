<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use  App\Http\Controllers\DocumentController;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use  App\Models\User;
use  App\Models\State;
use  App\Models\Region;
use  App\Models\Document_upload as Upload;
use  App\Models\User_roles as Roles;
use  App\Models\User_details as Details;
use  App\Models\Institution_status;
use App\Models\Notice;
use  App\Models\System_settings;
use  App\Models\Supervision;

use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Helmesvs\Notify\Facades\Notify;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function profile($id){
        if(User::findOrFail($id)){
            $user =User::findOrFail($id);
            $usercollection = User::getUser($user);
            $instcollection = Institution_status::where('isApproved',1)->get();
            //check if users did upload nric before
            $nric_pdf = Upload::retrieve_file('users',$user->_id)->first();

            // return Auth::user()->mentee->mentor;


            if(in_array(User::findOrFail($id)->role->name, ['teacher', 'entrepreneur'])) {
                $roles =  Roles::select('_id as id', 'name')->where([['name', '<>', 'admin'],
                ['name', '<>', 'student'],
                ['name', '<>', 'instructor'],
                ['name', '<>', 'secretariat']])->get();
            }

            if(in_array(User::findOrFail($id)->role->name,['student','entrepreneur'])){
                $mentorcollection = ($user->mentee) ? collect($user->mentee->mentor->details) : collect();
            }
            else{
                $mentorcollection = collect();
            }


            return view('eusahawan.secretariat.user-profile')->with('user',$usercollection)
                                            ->with('user_id', $user->_id)
                                            ->with('roles', $roles)
                                            ->with('user_', $user)
                                            ->with('states',State::get())
                                            ->with('nric_file',collect($nric_pdf))
                                            ->with('institutions', $instcollection)
                                            ->with('mentor', $mentorcollection)
                                            ->withSuccess('You have signed-in');
        }
        Notify::error("You are not allowed to access.", "Alert",["closeButton" => true]);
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
        'roles_id' => 'required'
        ]);

        $user = User::where('_id',$id)->firstOrFail();
        $user_details = Details::where('user_id',$id)->firstOrFail();
        if(!$user->registerComplete){
            $results = User::updateUser($request,$id);
            Notify::success("Successfully submit your profile. Please wait for admin approval.", "Success",["closeButton" => true]);
            return redirect('account-pending');
        }

        if(($user->registerComplete == 1) AND ($user->isApproved == 1)){
            Notify::success("Successfully update user profile.", "Success",["closeButton" => true]);
            $results = User::updateUser($request,$id);
            // if($user_details->isDirty('roles_id')) {
            //     $links = session()->has('links') ? session('links') : [];
            //     $currentLink = request()->path();
            //     array_unshift($links, $currentLink);
            //     session(['links' => $links]);
            //     return redirect(session('links')[2]);
            // }
            return redirect()->back();    
        }

        $results = User::updateUser($request,$id);
        Notify::success("Successfully submit your updated profile. Please wait for admin approval.", "Success",["closeButton" => true]);
        return redirect('account-pending');
    
    }

}
