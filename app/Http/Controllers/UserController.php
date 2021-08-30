<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
#use  App\Models\User_roles as User;


class UserController extends Controller
{
    //
    public function userProfile(Request $request){

        $request->validate([
            'nric' => 'required',
            'address' => 'required'
        ]);

        return redirect("profile");

    }
   
}
