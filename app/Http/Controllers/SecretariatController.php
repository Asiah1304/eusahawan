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

class SecretariatController extends Controller
{

    public function activeUsers(){
        $route_name = Route::currentRouteName(); 
        $role = substr($route_name, strrpos($route_name, '.' )+1);
        $role_name = Roles::select('_id as id', 'name')->where('name', '<>', 'teacher')->get();
        // return $role;
        if(in_array($role, array('student','entrepreneur')))
            return view('eusahawan.secretariat.'.$role.'-active')->with('mentors',User::whereHas('role', function ($q){
                $q->whereIn('name',['teacher','instructor','secretariat']);
            })->where('registerComplete',1)->where('isApproved',1)->where('isActive',1)->get());

        return view('eusahawan.secretariat.'.$role.'-active')->with('roles',$role_name);
    }

    public function listUsers($role){

        $users = User::whereHas('role', function ($q) use ($role){
            $q->where('name',$role);
        })
        ->where(['isApproved' =>1,
                 'registerComplete'=>1])
        ->get();

        $usercollection = collect($users);
        $users= $usercollection->map(function($user) use ($usercollection){
                   $data = array();
                    if (in_array($user->role->name, array('student','teacher','instructor'),true)) {
                        $data['institution'] = ($user->institution ) ? $user->institution->name :'Not Assigned' ;
                    }
                    else if ($user->role->name == 'entrepreneur'){
                        $data['company'] = ($user->company) ? $user->company->name :'No Company Name' ;
                        $data['sector'] = ($user->company) ? $user->company->sector->name :'No Sector' ;
                        $data['state_company'] = ($user->company) ? $user->company->state->name :'No State' ;
                        $data['region_company'] = ($user->company) ? $user->company->region->name :'No Region' ;
                        $data['created_at'] = ($user->company) ? $user->company->dateEstablished : 0000;

                    }

                    $data=array_merge($data,
                    [
                            'id' => $user->_id,
                            'fullName' => strtoupper($user->details->fullName),
                            'nric'=> $user->nric,
                            'email' => $user->email,
                            'state' => collect($user->details->state)->get('name'),
                            'region'=> collect($user->details->region)->get('name'),
                            'role' => $user->role->name,
                            'isBanned' => $user->isBanned,
                            'mentor_id' => ($user->mentee) ? $user->mentee->mentor_id : '',
                            'mentor_name' => ($user->mentee) ? $user->mentee->mentor->details->fullName : ''
                     ]);
                    return $data;
                            
        });


        return DataTables::of($users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action','
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/mye-usahawan/{{$role}}/{{$id}}">
            <i class="fa fa-eye"></i>
        </a>
        @if(in_array($role,["student","entrepreneur"]))
        <a  class="btn btn-labeled btn-success text-white" type="button"  data-placement="top" data-title="LANTIK" data-toggle="modal" data-target="#assign-mentor" data-value="{{$fullName}}" data-id="{{$mentor_id}}" data-mentor="{{$mentor_name}}" data-href="/mye-usahawan/assign-supervision/{{$id}}">
            <i class="fa fa-user"></i>
        </a>  
        @endif
        @if($isBanned == 0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock"></i>
        </a>
        @endif
        ')
        ->make(true);

    }

    public function listUsersUser($role){

        $users = User::whereHas('role', function ($q) use ($role){
            $q->where('name',$role);
        })
        ->where(['isApproved' =>1,
                 'registerComplete'=>1])
        ->get();

        $usercollection = collect($users);
        $users= $usercollection->map(function($user) use ($usercollection){
                   $data = array();
                    if (in_array($user->role->name, array('student','teacher','instructor'),true)) {
                        $data['institution'] = ($user->institution ) ? $user->institution->name :'Not Assigned' ;
                    }
                    else if ($user->role->name == 'entrepreneur'){
                        $data['company'] = ($user->company) ? $user->company->name :'No Company Name' ;
                        $data['sector'] = ($user->company) ? $user->company->sector->name :'No Sector' ;
                        $data['state_company'] = ($user->company) ? $user->company->state->name :'No State' ;
                        $data['region_company'] = ($user->company) ? $user->company->region->name :'No Region' ;
                        $data['created_at'] = ($user->company) ? $user->company->dateEstablished : 0000;

                    }

                    $data=array_merge($data,
                    [
                            'id' => $user->_id,
                            'fullName' => strtoupper($user->details->fullName),
                            'nric'=> $user->nric,
                            'email' => $user->email,
                            'state' => collect($user->details->state)->get('name'),
                            'region'=> collect($user->details->region)->get('name'),
                            'role' => $user->role->name,
                            'isBanned' => $user->isBanned,
                            'mentor_id' => ($user->mentee) ? $user->mentee->mentor_id : '',
                            'mentor_name' => ($user->mentee) ? $user->mentee->mentor->details->fullName : ''
                     ]);
                    return $data;
                            
        });


        return DataTables::of($users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action','
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/mye-usahawan/sec/{{$role}}/profile/{{$id}}">
            <i class="fa fa-pencil-square-o"></i>
        </a>
        @if(in_array($role,["student","entrepreneur"]))
        <a  class="btn btn-labeled btn-success text-white" type="button"  data-placement="top" data-title="LANTIK" data-toggle="modal" data-target="#assign-mentor" data-value="{{$fullName}}" data-id="{{$mentor_id}}" data-mentor="{{$mentor_name}}" data-href="/mye-usahawan/sec/assign-supervision/{{$id}}">
            <i class="fa fa-user"></i>
        </a>  
        @endif
        @if($isBanned == 0)
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="BAN" href="/mye-usahawan/sec/banned/{{$role}}/{{$id}}">
            <i class="fa fa-unlock"></i>
        </a>
        @endif
        @if($isBanned == 1)
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="BATAL BAN" href="/mye-usahawan/sec/permitted/{{$role}}/{{$id}}">
            <i class="fa fa-lock"></i>
        </a>
        @endif
        ')
        ->make(true);

    }

    
    public function listActiveInstitution(){

        $institutions = Institution_status::where('isApproved',1)->get();

        $institutecollection = collect($institutions);
        $institutions= $institutecollection->map(function($institute) use ($institutecollection){
                    $data=
                    [
                            'id' => $institute->institution->_id,
                            'name' => strtoupper($institute->institution->name),
                            'type' => $institute->institution->type,
                            'createdBy' => $institute->user->details->fullName,
                            'postcode'=> $institute->institution->postcode,
                            'state' => collect($institute->institution->state)->get('name'),
                            'region'=> collect($institute->institution->region)->get('name')
                     ];
                    return $data;
                            
        });

        return DataTables::of($institutions)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action','
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/mye-usahawan/sec/institution/{{$id}}">
            <i class="fa fa-eye"></i>
        </a>')
        ->make(true);
        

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
             


        return view('eusahawan.secretariat.detail')->with('user',$usercollection)
                                            ->with('states',State::get())
                                            ->with('mentor', $mentorcollection)
                                            ->with('nric_file',collect($nric_pdf))
                                            ->with('institutions',$institutions);
                                            
    }


    /**ACTIVATE AND INACTIVATE THE USER */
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

}
