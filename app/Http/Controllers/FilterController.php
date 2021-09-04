<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Hash;
use Session;
use  App\Models\User_roles as Roles;
use Illuminate\Support\Facades\Auth;

class FilterController extends Controller
{
    public function filterUser(){

        /**
         * Status   isActive    registerComplete    hasApproved
         * init         1                0                   0           -- pending at user side, not show at admin
         * pending      1               1               0           -- pending at admin
         * approve      1               1               1           -- approved by admin
         * reject       1               0               1           -- pending at user to complete the user profile
         * cancel       -- delete user from db
         * 
         */

        $data['roles'] = Roles::where('name', '<>', 'admin')->get();
        return $data;
    }

}
