<?php

namespace App\Http\Controllers;

use App\Imports\UsersImport;
use Illuminate\Http\Request;
use  App\Models\User_roles as Roles;
use  App\Models\User_details as UserDetails;
use  App\Models\User_occupation as Occupation;
use  App\Models\User;
use  App\Models\State;
use  App\Models\Region;
use App\Models\Institution_status;
use  App\Models\Document_upload as Upload;
use App\Models\Event\Event;
use App\Models\Event\Event_attendance;
use App\Models\Event\Event_expense;
use App\Models\Notice;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Carbon\Carbon;
use Helmesvs\Notify\Facades\Notify;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use PDF;
// use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Event_status;
use App\Models\Event\Event_status as EventEvent_status;
use Spatie\MediaLibrary\Conversions\ImageGenerators\Pdf as ImageGeneratorsPdf;

class UserController extends Controller
{
    //
    public function __construct(){
        $this->middleware('auth.lock');

    }

    public function notice(){
        return Notice::where('start','>=' ,now())->where('end','>=',now())->where(function($query){
            if( Auth::user()->role->name != 'admin')
            return $query
            ->where('role','all')
            ->orWhere('role', '=', Auth::user()->role->name);
        })->get();
    }

    public function index(){
     

        
        if (Auth::check()){
            $user = Auth::user()->role->name;  
            $status = Auth::user()->registerComplete;
            $isApproved = Auth::user()->isApproved;
            if (!$status || !$isApproved){
                Notify::error("Account currently pending at admin approval", "Alert",["closeButton" => true]);
                return redirect('account-pending');
            }
            
            $entrepreneur = User::whereHas('role', function ($q){
                $q->whereIn('name',['entrepreneur']);
            })->count();          
            $users = User::whereNotNull('last_seen')->where('last_seen','>',now()->subMinutes(2))->count();
            $events = EventEvent_status::where('status','approve')->count(); 


            $result = Event_expense::whereHas('event',function($q){
                return $q->whereHas('status',function($w){

                    return $w->where('status','approve');
                });
            })->get();
            $total=0;
   
            foreach($result as $data){
                $total += number_format((double)$data->expenses, 2, '.', '');
            } 
            
            return view('dashboard')
                        ->with('entrepreneur',$entrepreneur)
                        ->with('users',$users)
                        ->with('events',$events)                        
                        ->with('expenses',$total)
                        ->with('user',$user)

                        ->withSuccess('Signed in');
         
        }        
       
    }

    public function profile(){
        if(Auth::check()){
            $user =Auth::User();
            $usercollection = User::getUser($user);
            $instcollection = Institution_status::where('isApproved',1)->get();
            //check if users did upload nric before
            $nric_pdf = Upload::retrieve_file('users',$user->_id)->first();

            // return Auth::user()->mentee->mentor;


            if(in_array(Auth::user()->role->name,['student','entrepreneur'])){
                $mentorcollection = (Auth::user()->mentee) ? collect(Auth::user()->mentee->mentor->details) : collect();
            }
            else{
                $mentorcollection = collect();
            }


            return view('user.user-profile')->with('user',$usercollection)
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
        ]);

        $user = User::where('_id',$id)->firstOrFail();
        if(!$user->registerComplete){
            $results = User::updateUser($request,$id);
            Notify::success("Successfully submit your profile. Please wait for admin approval.", "Success",["closeButton" => true]);
            return redirect('account-pending');
        }

        if(($user->registerComplete == 1) AND ($user->isApproved == 1)){
            Notify::success("Successfully update user profile.", "Success",["closeButton" => true]);
            $results = User::updateUser($request,$id);
            return redirect()->back();    
        }

        $results = User::updateUser($request,$id);
        Notify::success("Successfully submit your updated profile. Please wait for admin approval.", "Success",["closeButton" => true]);
        return redirect('account-pending');
    
    }


    public function getRegion(Request $request){
        $region = Region::where('state_id', $request->state_id)->get();
        return $region;
    }

    public function userDetail($id){
        
        $user = User::findOrFail($id);
        $usercollection = User::getUser($user);
        //check if users did upload nric before
        $nric_pdf = Upload::retrieve_file('users',$user->_id)->first();

        if(in_array($usercollection['role'],['student','entrepreneur'])){
            $mentorcollection = ($user->mentee) ? collect($user->mentee->mentor->details) : collect();
        }
        else{
            $mentorcollection = collect();
        }
        $institutions  = Institution_status::where('isApproved',1)->get();   
       
        

        // dd ($usercollection); 
             


        return view('eusahawan.user.detail')->with('user',$usercollection)
                                            ->with('states',State::get())
                                            ->with('mentor', $mentorcollection)
                                            ->with('nric_file',collect($nric_pdf))
                                            ->with('institutions',$institutions);
                                            
    }
    

    public function userBanned($id){
        
        $user = User::findOrFail($id);
        $user->update(["isBanned" => 1]);
        Notify::success("Successfully banned user account.", "Success",["closeButton" => true]);
        return redirect()->back();
                                            
    }

    public function userPermitted($id){
        
        $user = User::findOrFail($id);
        $user->update(["isBanned" =>0]);
        Notify::success("Successfully permitted user account.", "Success",["closeButton" => true]);
        return redirect()->back();
                                            
    }
    

    public function updateInstitutionIstutor(Request $request,$id){

        
        $data = $request->validate([
            'institution_id' => 'required',
            ]);
        $user = User::where('_id',$id)->firstOrFail();
        $user->update(["institution_id" =>$data["institution_id"]]);

        if(Auth::user()->role->name == 'admin'){
            Notify::success("Successfully update institution.", "Success",["closeButton" => true]);
            return redirect('mye-usahawan/' . $user->role->name .'/' . $id);
        }
        else{
            
            Notify::success("Successfully update your institution.", "Success",["closeButton" => true]);
            return redirect('mye-usahawan/my-institution');
        }
    }

    // public function import() 
    // {
    //     // Excel::import(new UsersImport, 'users.xlsx');  
    //     Excel::import(new UsersImport, request()->file('your_file'));      

    //     return redirect('/home');
    //     // ->with('success', 'All good!');
    // }   
}
