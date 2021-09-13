<?php

namespace App\Http\Controllers;
use  App\Models\User_details as UserDetails;
use  App\Models\Document_upload as Upload;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct()
    {
       $this->middleware('auth');
    }

    public function index(){
        return view('document.general-document');       
       
    }

    public static function upload_profileImg($file,$user_id){
       
        $extension = $file->extension();
        $filename =$user_id.'.'.$extension;
        $path='public/profileImg';
        $storage = Storage::disk('local')->putFileAs(
            $path,
            $file,
            $filename
        );

        UserDetails::where('user_id',$user_id)->update(['profileImg'=>'profileImg/'.$filename]);

       
    }

    public function downloadFile($type,$path){
     
        $folder =  explode("_",$path);
        $download_path = $type.'/'.$folder[0].'/'.$path;
        $file = Storage::disk('local')->get($download_path);
       
        return Response($file)
                ->header('Content-Type', 'application/octet-stream');
    }

    public function uploadFile(Request $request){
        if(Auth::user()->role->name =='admin' && $request->type == 'general')
        {
            $files = $request->file('fields');
            foreach ($files as $file) {
                Upload::upload_file('users',Auth::id(),'general','general',$file);
            }
        }
        return back()->with('message','Upload Successfully!!');
    }
}
