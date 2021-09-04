<?php

namespace App\Http\Controllers;
use  App\Models\User_details as UserDetails;
use Illuminate\Support\Facades\Storage;



use Illuminate\Http\Request;


class FileTransferController extends Controller
{
    
    public function download(Request $request){

    }

    public function upload_profileImg($file,$user_id){
       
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
}
