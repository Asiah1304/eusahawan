<?php

namespace App\Http\Controllers;
use  App\Http\Controllers\FileTransferController;
use Illuminate\Http\Request;
use  App\Models\User_roles as Roles;
use  App\Models\User_details as UserDetails;
use  App\Models\User_occupation as Occupation;
use  App\Models\User;
use  App\Models\State;
use  App\Models\Region;
use  App\Models\Document_upload as Upload;


use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class UserController extends Controller
{
    //
    

    public function __construct(FileTransferController $filetransfer){
        $this->filetransfer = $filetransfer;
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
            $collection = $collection->merge(collect($user->occupation)->map(function($occupation){
                return $occupation;
            }));

            //check if users did upload nric before
            $nric_pdf = Upload::retrieve_file('users',$user->_id)->first();
            return view('user.userProfile')->with('user',$collection)
                                            ->with('states',State::get())
                                            ->with('nric_file',collect($nric_pdf))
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


    $occupation = $request->only('eduLevel','occupation','position','expertise','start_year','end_year');
    
    User::where('_id',$id)
                ->update($request->only('email'), 
                ['upsert' => true]);

    //user Details
    if(UserDetails::where('user_id',$id)->first()) UserDetails::where('user_id',$id)->update($data);
    else UserDetails::create(array_merge(['user_id'=>$id],$data));

    //user occupation
    if(Occupation::where('user_id',$id)->first()) Occupation::where('user_id',$id)->update($occupation);
    else Occupation::create(array_merge(['user_id'=>$id],$occupation));

    //upload file
    if($request->file('uploadNRIC')) $storage= Upload::upload_file('users',$id,'private','nric',$request->file('uploadNRIC'));
    //upload profileImg
    if($request->file('profileImg')) $this->filetransfer->upload_profileImg($request->file('profileImg'),$id);


    $status = $this->updateStatus($id);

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


    public function updateStatus($user_id){
        //where user is been rejected for approval
        User::where('_id',$user_id)->where('isApproved',1)->where('registerComplete',0)->update(['isApproved' => 0]);

        //normal action
        User::where('_id',$user_id)->update(['registerComplete'=>1]);
        return true;
       
    }
   
}
