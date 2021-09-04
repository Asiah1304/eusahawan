<?php

namespace App\Http\Controllers;
use  App\Http\Controllers\FileTransferController;
use Illuminate\Http\Request;
use  App\Models\User_roles as Roles;
use  App\Models\User_details as UserDetails;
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
   
     User::where('_id',$id)
                ->update($request->only('email'), 
                ['upsert' => true]);

    if(UserDetails::where('user_id',$id)->first()) UserDetails::where('user_id',$id)->update($data);
    else UserDetails::create(array_merge(['user_id'=>$id],$data));
    //upload file
    if($request->file('uploadNRIC')) $storage= Upload::upload_file('users',$id,'private','nric',$request->file('uploadNRIC'));
    //upload profileImg
    if($request->file('profileImg')) $this->filetransfer->upload_profileImg($request->file('profileImg'),$id);

    User::where('_id',$id)->update(['registerComplete'=>1]);

    return redirect("user-profile"); 
    }


    public function getRegion(Request $request){

        $region = Region::where('state_id', $request->state_id)->get();
        return $region;
    }

    public function userDetail($id){
        $user = User::findOrFail($id);
        return view('eusahawan.user.detail')->with('user',$user);
    }


    public function getUser($category){
        //TODO: Only admin can access
        $users=User::whereHas('role', function ($q) use ($category){
            $q->where('name','=',$category);
        })
        ->where('isApproved', 1)
        ->where('isRegisteredComplete', 1)
        ->with(['details','details.state','details.region'])
        ->get();

        return DataTables::of( $users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('region', function ($q){
            // dd($test['details']['state_id']);
            return $q['details']['region']['name'];

        })
        ->addColumn('state', function ($q){
            // dd($test['details']['state_id']);
            return $q['details']['state']['name'];

        })
        ->addColumn('action','
        <a  class="btn btn-labeled btn-primary" type="button" data-toggle="tooltip" data-placement="top" title="View" href="/mye-usahawan/user/{{$_id}}">
            <i class="fa fa-eye"></i>
        </a>')
        ->make(true);
    }
   
}
