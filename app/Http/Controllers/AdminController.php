<?php

namespace App\Http\Controllers;

use  App\Http\Controllers\DocumentController;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use  App\Models\User;
use  App\Models\State;
use  App\Models\Region;
use  App\Models\User_roles as Roles;
use  App\Models\Company_positions as Positions;
use  App\Models\User_details as Details;
use App\Models\Institution as Institutions;
use  App\Models\Institution_status;
use App\Models\Notice;
use  App\Models\System_settings;
use  App\Models\Supervision;
use  App\Models\Document_upload as Upload;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Helmesvs\Notify\Facades\Notify;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    //

    public function __construct(DocumentController $filetransfer){
       $this->filetransfer = $filetransfer;
       $this->id = Roles::where('name','admin')->first()['_id'];
       $this->middleware('auth');
       $this->middleware('auth.lock');
     
    }

     //*************Pending User Action************************* */
    public function pendingUser(){
        return view('eusahawan.user.pending')
        ->with('roles', Roles::where('name','<>','admin')->get());
    }

    public function AdminActionUser($action,$user_id){

        if ($action == 'approve'){
            User::where('_id',$user_id)->update(['isApproved'=> 1]);
            Notify::success("BERJAYA MELULUSKAN PENGGUNA.", "BERJAYA",["closeButton" => true]);

        } 
        else if($action == 'reject'){
            User::where('_id',$user_id)->update(['isApproved'=> 1,'registerComplete'=> 0]);
            Notify::success("BERJAYA MENOLAK PENGGUNA.", "BERJAYA",["closeButton" => true]);

        } 
        else if($action == 'cancel') {
            User::deleteRecord($user_id);
            Notify::success("BERJAYA MEMBATALKAN PENGGUNA.", "BERJAYA",["closeButton" => true]);
        }

        return redirect('/mye-usahawan/pending-user');
    }

    public function listPendingUser(){

        $users = User::where('isActive',1)
                        ->where('registerComplete',1)
                        ->where('isApproved',0)->get();

        $usercollection = collect($users);

        $users= $usercollection->map(function($user) use ($usercollection){
                $nricfile = collect(Upload::retrieve_file('users', $user->_id)->first());
            return [
                'id' => $user->_id,
                'fullName' => strtoupper($user->details->fullName),
                'nric'=> $user->nric,
                'roles' => strtoupper($user->role->name),
                'email' => $user->email,
                'state' => collect($user->details->state)->get('name'),
                'region'=> collect($user->details->region)->get('name'),
                'icdoc' => (count($nricfile) != 0) ? '<a href="/download?path=' . $nricfile->get("path") . '">' . $nricfile->get("name") . '</a>' : "N/A"
            ];
            
        }); 
        return DataTables::of($users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/mye-usahawan/admin-action/approve/{{$id}}">
            <i class="fa fa-check" style="color:white;"></i>
        </a>  
        <a  class="btn btn-labeled btn-warning" type="button"  data-placement="top" title="TOLAK"  data-title="TOLAK"   data-toggle="modal" data-target="#confirm-delete" data-value="{{$fullName}},{{$nric}}" data-href="/mye-usahawan/admin-action/reject/{{$id}}">
            <i class="fa fa-remove" style="color:white;"></i>
        </a>  
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" title="BATAL" data-title="Cancel"  data-toggle="modal" data-target="#confirm-delete" data-value="{{$fullName}},{{$nric}}" data-href="/mye-usahawan/admin-action/cancel/{{$id}}">
            <i class="fa fa-trash" style="color:white;"></i>
        </a>
        ')->make(true);
    }

    public function listAllUser()
    {

        $users = User::where([
                'isApproved' => 1,
                'registerComplete' => 1
            ])
            ->get();

        $usercollection = collect($users);
        $users = $usercollection->map(function ($user) use ($usercollection) {
          /* $data = array();
            if (in_array($user->role->name, array('student', 'teacher', 'instructor'), true)) {
                $data['institution'] = ($user->institution) ? $user->institution->name : 'Not Assigned';
            } else if ($user->role->name == 'entrepreneur') {
                $data['company'] = ($user->company) ? $user->company->name : 'No Company Name';
                $data['sector'] = ($user->company) ? $user->company->sector->name : 'No Sector';
                $data['state_company'] = ($user->company) ? $user->company->state->name : 'No State';
                // $data['region_company'] = ($user->company) ? $user->company->region->name : 'No Region';
                $data['region_company'] = optional($user->company->region)->name ?? 'No Region';
                $data['created_at'] = ($user->company) ? $user->company->dateEstablished : 0000;
            }*/

            $data = [];

            $roleName = optional($user->role)->name;

            if (in_array($roleName, ['student', 'teacher', 'instructor'], true)) {

                $data['institution'] = optional($user->institution)->name ?? 'Not Assigned';

            } elseif ($roleName === 'entrepreneur') {

                $data['company'] = optional($user->company)->name ?? 'No Company Name';
                $data['sector'] = optional(optional($user->company)->sector)->name ?? 'No Sector';
                $data['state_company'] = optional(optional($user->company)->state)->name ?? 'No State';
                $data['region_company'] = optional(optional($user->company)->region)->name ?? 'No Region';
                $data['created_at'] = optional($user->company)->dateEstablished ?? '0000';
            }


            /*$data = array_merge(
                $data,
                [
                    'id' => $user->_id,
                    'fullName' => strtoupper($user->details->fullName),
                    'nric' => $user->nric,
                    'email' => $user->email,
                    'state' => collect($user->details->state)->get('name'),
                    'region' => collect($user->details->region)->get('name'),
                    'role' => $user->role->name,
                    'isBanned' => $user->isBanned,
                    'mentor_id' => ($user->mentor_id) ? $user->mentor_id : '',
                    'mentor_name' => ($user->mentor_id) ? $user->mentor->details->fullName : ''
                ]

                
            );*/
            $data = array_merge($data, [
                'id' => $user->_id,
                'fullName' => strtoupper(optional($user->details)->fullName ?? ''),
                'nric' => $user->nric,
                'email' => $user->email,
                'state' => optional($user->details->state ?? null)->name ?? '',
                'region' => optional($user->details->region ?? null)->name ?? '',
                'role' => optional($user->role)->name ?? '',
                'isBanned' => $user->isBanned,
                'mentor_id' => $user->mentor_id ?? '',
                'mentor_name' => optional(optional($user->mentor)->details)->fullName ?? '',
            ]);


            return $data;
        });

        return DataTables::of($users)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/reports/user-report/user-details/{{$id}}">
            <i class="fa fa-eye"></i>
        </a>
        ')
            ->make(true);
    }

    //****************Active Users Action*****************************/
    public function activeUsers(){
        $route_name = Route::currentRouteName(); 
        $role = substr($route_name, strrpos($route_name, '.' )+1);
        $institutions = Institution_status::where('isApproved',1)->get();
        $role_name = Roles::select('_id as id', 'name')->where('name', '<>', 'teacher')->get();
        // return $role;
        if(in_array($role, array('student','entrepreneur')))
            return view('eusahawan.user.'.$role.'-active');
            // ->with('mentors',User::whereHas('role', function ($q){
            //     $q->whereIn('name',['teacher','instructor','secretariat']);
            // })->where('registerComplete',1)->where('isApproved',1)->where('isActive',1)->get());

        return view('eusahawan.user.'.$role.'-active')->with('roles',$role_name)->with('institutions', $institutions);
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
                            'mentor_id' => ($user->mentor_id) ? $user->mentor_id : '',
                            'mentor_name' => ($user->mentor_id) ? $user->mentor->details->fullName : ''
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
        <a  class="btn btn-labeled btn-success text-white" type="button"  data-placement="top" data-title="SERAH" data-toggle="modal" data-target="#assign-mentor" data-value="{{$fullName}}" data-id="{{$mentor_id}}" data-mentor="{{$mentor_name}}" data-href="/mye-usahawan/assign-supervision/{{$id}}">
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

    /******************Institution Pending Action************ */
    public function pendingInstitution(){
        return view('eusahawan.institution.pending');
    }

    public function listPendingInstitution(){

        $institutions = Institution_status::where('isApproved',0)->get();

        $institutecollection = collect($institutions);
        $institutions= $institutecollection->map(function($institute) use ($institutecollection){
                                                $data=
                                                    [
                                                            'id' => $institute->_id,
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
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/mye-usahawan/admin-action/institute/approve/{{$id}}">
            <i class="fa fa-check"></i>
        </a>  
        <a  class="btn btn-labeled btn-warning" type="button"  data-placement="top" data-title="TOLAK"  data-toggle="modal" data-target="#confirm-delete" data-value="{{$name}}" data-href="/mye-usahawan/admin-action/institute/reject/{{$id}}">
            <i class="fa fa-remove"></i>
        </a>  
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" data-title="BATAL" data-toggle="modal" data-target="#confirm-delete" data-value="{{$name}}" data-href="/mye-usahawan/admin-action/institute/cancel/{{$id}}">
            <i class="fa fa-trash"></i>
        </a>
        ')->make(true);

    }

    public function assignSupervision(Request $request, $id){
        if(Supervision::where("mentee_id",$id)->first()){
            Notify::error("PENGGUNA TELAH MEMPUNYAI MENTOR.", "GAGAL",["closeButton" => true]);
            return back();
        }

        Supervision::create([
            "mentor_id" => $request->mentor_id,
            "mentee_id" => $id
        ]);
        Notify::success("BERJAYA MELANTIK MENTOR.", "BERJAYA",["closeButton" => true]);

        return back();

    }

    public function listActiveInstitution(){

        $institutions = Institution_status::where('isApproved',1)->orderBy('created_at', 'desc')->get();

        $institutecollection = collect($institutions)->sortByDesc('created_at');
        $institutions= $institutecollection->map(function($institute) use ($institutecollection){
                    $data=
                    [
                            'id' => $institute->institution->_id,
                            'name' => strtoupper($institute->institution->name),
                            'type' => $institute->institution->type,
                            'createdBy' => $institute->user->details->fullName,
                            'postcode'=> $institute->institution->postcode,
                            'state' => collect($institute->institution->state)->get('name'),
                            'region'=> collect($institute->institution->region)->get('name'),
                            'created_at' => $institute->institution->created_at->format('Y-m-d H:i:s'),
                     ];
                    return $data;
                            
        });

        return DataTables::of($institutions)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action','
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/mye-usahawan/institution/{{$id}}">
            <i class="fa fa-eye"></i>
        </a>')
        ->make(true);  

    }

    public function reportInstitution(Request $request)
    {
        // Retrieve filters from the request
        $pentadbiran = $request->input('pentadbiran');
        $district = $request->input('district');

        // Query the institutions based on the filters
        $query = Institution_status::where('isApproved', 1);

        // Apply pentadbiran filter if provided
        if (!empty($pentadbiran)) {
            $query->whereHas('institution', function ($q) use ($pentadbiran) {
                $q->where('type', $pentadbiran);
            });
        }

        // Apply district filter if provided
        if (!empty($district)) {
            $query->whereHas('institution', function ($q) use ($district) {
                $q->where('region_id', $district);
            });
        }

        // Order the results by created_at
        $institutions = $query->orderBy('created_at', 'desc')->get();

        // Transform the collection
        $institutecollection = collect($institutions)->sortByDesc('created_at');
        $institutions = $institutecollection->map(function ($institute) {
            return [
                    'id' => $institute->institution->_id,
                    'name' => strtoupper($institute->institution->name),
                    'type' => $institute->institution->type,
                    'nophone' => $institute->institution->nophone,
                    'createdBy' => $institute->user->details->fullName,
                    'postcode' => $institute->institution->postcode,
                    'state' => collect($institute->institution->state)->get('name'),
                    'region' => collect($institute->institution->region)->get('name'),
                    'created_at' => $institute->institution->created_at->format('Y-m-d H:i:s'),
                ];
        });

        // Return the data for DataTables
        return DataTables::of($institutions)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/mye-usahawan/institution/{{$id}}">
            <i class="fa fa-eye"></i>
        </a>')
            ->make(true);
    }


    public function AdminActionInstitute($action,$id){

        if ($action == 'approve'){
            Institution_status::find($id)->update(['isApproved'=> 1]);
            Notify::success("SEKOLAH BERJAYA DILULUSKAN.", "BERJAYA",["closeButton" => true]);
        } 
        else if($action == 'reject'){
            Institution_status::find($id)->update(['isApproved'=> -1]);
            Notify::success("SEKOLAH BERJAYA DITOLAK.", "BERJAYA",["closeButton" => true]);
        } 
        else if($action == 'cancel') {
            Institution_status::deleteRecord($id);
            Notify::success("SEKOLAH BERJAYA DIBATALKAN", "BERJAYA",["closeButton" => true]);

        }
        return redirect("mye-usahawan/pending-institution");
    }

    /*******************Administrative tools  Settings */

    public function systemSettings(){
        $states=State::get();
        $positions=Positions::get();
        $hasRemaining = $positions->where('remaining')->first();
        $certificate = Certificate::all();
        return view('admin.system_settings')->with('states',$states)->with('positions', $positions)->with('hasRemaining', $hasRemaining)->with('certificate',$certificate);
    }

    public function createSystemSettings(Request $request){
      $data =$request->validate([
            'tableName' => 'required',
            'name' => 'required',
        ]);
        if($request->tableName == 'State') State::create(['name' => $request->name]);
        else if($request->tableName == 'Region'){ 
            Region::create([
                'state_id' => $request->state_id,
                'name' => strtoupper($request->name)
            ]);
        }
        else if($request->tableName == 'Position') {
            Positions::create(['name' => $request->name]);
        }
        else System_settings::create($data);

        Notify::success("BERJAYA MENCIPTA ITEM " . strtolower($request->tableName) . ".", "BERJAYA",["closeButton" => true]);

        return redirect('admin-tools/system-settings');
    }

    public function listSystemSettings($tableName){

       if($tableName == 'state') $data = State::orderBy('created_at','DESC')->get();
       else if ($tableName =='region') {
           $data = Region::get();
       }
       else if($tableName == 'position') $data = Positions::orderBy('created_at','ASC')->get();
       else $data = System_settings::where('tableName',$tableName)->orderBy('created_at','DESC')->get();
       $datacollection = collect($data);
       $data = $datacollection->map(function($datum) use ($datacollection,$tableName){
            $data=
             [
                 'id' => $datum->_id,
                 'name' => strtoupper($datum->name),
                 'tableName' => $tableName,
                 'created_at' => $datum->created_at->format('d/m/Y H:i:s A'),
              ]; 
            if($tableName =='region') $data['state'] = $datum->state->name;  
            return $data;
                            
        });
       return DataTables::of($data)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" data-title="BATAL"  href="/admin-tools/delete-system-settings/'.$tableName.'/{{$id}}">
            <i class="fa fa-trash"></i>
        </a>
        ')->make(true);

    }


    public function deleteSystemSettings($category, $id)
    {
        $message = "Delete item in " . strtolower($category) . ".";

        if ($category == 'state') {
            $state = State::find($id);
            $state->regions()->delete(); // Delete associated regions
            $state->delete();
        } else if ($category == 'region') {
            Region::find($id)->delete();
        } else if ($category == 'position') {
            Positions::find($id)->delete();
        } else {
            System_settings::find($id)->delete();
        }

        Notify::error($message, "PADAM", ["closeButton" => true]);
        return back()->with('message', "BERJAYA PADAM.");
    }



    public function listAdmin(){
        return view('admin.index');
    }

    public function getlistAdmin(){
        $users = User::whereHas('role', function ($q){
            $q->where('name','admin');
        })
        ->get();

        $usercollection = collect($users);
        $users= $usercollection->map(function($user) use ($usercollection){
                   $data = array();
                    $data=array_merge($data,
                    [
                            'id' => $user->_id,
                            'fullName' => strtoupper($user->details->fullName),
                            'nric'=> $user->nric,
                            'email' => $user->email
                     ]);
                    return $data;
                            
        });
        return DataTables::of($users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action','
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href="/admin-tools/admin/{{$id}}">
            <i class="fa fa-edit"></i>
        </a>')
        ->make(true);
    }

    public function createAdminView(){
         return view('admin.create-admin');
    }
    public function createAdmin(Request $request){
        // return $request->only('email');
        $request->validate([ 'password' => 'min:6|required_with:confirmpassword|same:confirmpassword' ]);
        $admin=$request->validate([
            'nric' => 'required|numeric',
            'email' => 'required|email',
        ]);

        $admin_details =$request->validate([
            'fullName' => 'required',
            'dateofbirth' => 'required',
            'phoneNumber' => 'required',       
        ]);
        
       if(!User::where(['email'=> $request ->email,'roles_id'=>$this->id])->first()){
        $user = User::create([
            'nric' => $request->nric,
            'email' => $request->email,
            'roles_id' => $this->id,
            'isActive' => 1,
            'registerComplete' => 1,
            'isApproved' => 1,
            'lockout_time' => 1,
            'password' => Hash::make($request->password)
        ]);
        Details::create(array_merge(['user_id'=>$user['_id']],$admin_details));
        if($request->file('profileImg')) $this->filetransfer->upload_profileImg($request->file('profileImg'),$user['_id']);

        Notify::success("BERJAYA MENAMBAH PENTADBIR.", "BERJAYA",["closeButton" => true]);

        return redirect('/admin-tools/list-admin');


        }
        else{
            Notify::error("RALAT MENAMBAH PENTADBIR", "RALAT",["closeButton" => true]);
            return redirect('/admin-tools/list-admin');

        }
    
    }

    public function viewAdmin($id){
        $route_name = Route::currentRouteName(); 
        $action = substr($route_name, strrpos($route_name, '.' )+1);
        $user = User::findOrFail($id);

        $collection = collect($user);
        $collection= $collection->merge(collect([
            'role' => $user->role->name
        ]));
        $collection = $collection->merge(collect($user->details)->map(function($details){
            return $details;
        }));
        
        return view('admin.update-admin')->with('user',$collection)
                                        ->with('action',($action =='update') ? '' : 'readonly');
    }

    // public function updateAdmin(Request $request){
    //     $request->validate([ 'password' => 'min:6|required_with:confirmpassword|same:confirmpassword' ]);
    //     $admin=array_merge(
    //     ['roles_id'=> $this->id],
    //     $request->validate([
    //         'nric' => 'required|numeric',
    //         'email' => 'required|email',
    //     ]));

    //     User::where($admin)->update([ 'password' => Hash::make($request->password)]);
    //     return back()->with('message','Admin Password Changed !');
    // }

    public function updateAdmin(Request $request)
    {
        // Prepare the data to find the user
        $admin = [
            'nric' => $request->nric,
            'roles_id' => $this->id
        ];

        // Find the user by NRIC and roles_id
        $user = User::where($admin)->first();

        if (!$user) {
            Notify::error("PENTADBIR TIDAK DIJUMPAI.", "RALAT", ["closeButton" => true]);
            return back()->with('message', 'Admin not found!');
        }

        // Update the email and password if provided
        $user->update([
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|required_with:confirmpassword|same:confirmpassword']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Update the user details in the Details model
        $user->details()->update([
            'fullName' => $request->name,
            'dateofbirth' => $request->dateofbirth,
            'phoneNumber' => $request->phoneNumber
        ]);

        // Handle profile image upload if a new file is uploaded
        if ($request->file('profileImg')) {
            $this->filetransfer->upload_profileImg($request->file('profileImg'), $user['_id']);
        }

        // Flash success message
        Notify::success("BERJAYA MENGEMASKINI PENTADBIR.", "BERJAYA", ["closeButton" => true]);

        return back()->with('message', 'Admin details updated!');
    }


    
    /*************Financing System Settings *****************/
    public function financeSettings(){
        return view('admin.finance-setting');
    }
    public function listFinanceSettings($tableName){

        $data = System_settings::where('tableName',$tableName)->orderBy('created_at','DESC')->get();
        $datacollection = collect($data);
        $data = $datacollection->map(function($datum) use ($datacollection,$tableName){
            
                     $data=
                     [
                             'id' => $datum->_id,
                             'name' => strtoupper($datum->name),
                             'created_at' => $datum->created_at->format('d/m/Y H:i:s A'),
                      ];
                     return $data;
                             
         });
        return DataTables::of($data)
         ->escapeColumns([])
         ->addIndexColumn()
         ->addColumn('action', '
         <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" data-title="BATAL"  href="/admin-tools/delete-system-settings/'.$tableName.'/{{$id}}">
             <i class="fa fa-trash"></i>
         </a>
         ')->make(true);
 
     }

     public function createFinanceSettings(Request $request){
        $data =$request->validate([
              'tableName' => 'required',
              'name' => 'required',
          ]);
          System_settings::create($data);
          return redirect('admin-tools/finance-settings');
      }


    public function signboardSettings(){
        return view('admin.signboard-settings');
    }

    public function createSignboardSettings(Request $request){
        $data =$request->validate([
            'title' => 'required',
            'content' => 'required',
            'role' => 'required',
            'start' => 'required',
            'end' => 'required',
        ]);

        if(count($request->role) == 5){
            Notice::create([
                'title'=>$request->title,
                'content'=>$request->content,
                'role'=>'all',
                'start'=>Carbon::parse($request->start)->toDateTimeString(),
                'end'=>Carbon::parse($request->end)->toDateTimeString(),
            ]);
        }else{
            foreach($request->role as $role){
                Notice::create([
                    'title'=>$request->title,
                    'content'=>$request->content,
                    'role'=>$role,
                    'start'=>Carbon::parse($request->start)->toDateTimeString(),
                    'end'=>Carbon::parse($request->end)->toDateTimeString(),
                ]);  
            }
        }

        Notify::success("BERJAYA MENAMBAH NOTIFIKASI.", "BERJAYA",["closeButton" => true]);

        return redirect('admin-tools/signboard-settings');
    }


    public function listSignboardSettings(){
      
       $data = Notice::orderBy('created_at','DESC')->get();
       
       return DataTables::of($data)
        ->editColumn('start', function ($data) {
            return [
                'display' => Carbon::parse($data->start)->format('d/m/Y H:i:s A'),
            ];
        })
        ->editColumn('end', function ($data) {
            return [
                'display' => Carbon::parse($data->end)->format('d/m/Y H:i:s A'),
            ];
        })
       ->editColumn('created_at', function ($data) {
        return [
            'display' => Carbon::parse($data->created_at)->format('d/m/Y H:i:s A'),
        ];})
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-danger" type="button"  data-placement="top" data-title="BATAL"  href="/admin-tools/delete-signboard-settings/{{$_id}}">
            <i class="fa fa-trash"></i>
        </a>
        ')->make(true);


    }

    public function deleteSignboardSettings($id)
    {
        Notice::find($id)->delete();
        // $status = Notice::deleteSignboardSettings($id);
        Notify::success("NOTIS BERJAYA DIPADAM!", "PADAM",["closeButton" => true]);
        return redirect()->route('admin.settings.signboard');
        
        // Notify::error("Delete item in " . strtolower($id) . ".", "Delete",["closeButton" => true]);
        // return back()->with('message', "Delete Successfull");



    }

    public function certificateStore(Request $request)
    {
        // Validate request
        $request->validate([
            'employee_name' => 'required',
            'employee_position' => 'required',
        ]);

        // Store or update your certificate information
        // Assuming a single row for simplicity
        $certificate = Certificate::firstOrNew([]);
        $certificate->employee_name = $request->employee_name;
        $certificate->employee_position = $request->employee_position;
        $certificate->save();

        return redirect()->back()->with('success', 'Certificate settings updated successfully.');
    }
}
