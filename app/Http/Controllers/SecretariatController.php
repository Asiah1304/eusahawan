<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SecretariatController extends Controller
{
    public function listUsers(){
        $route_name = Route::currentRouteName(); 
        $role = substr($route_name, strrpos($route_name, '.' )+1);
        // return $role;
        if(in_array($role, array('student','entrepreneur')))
            return view('eusahawan.user.'.$role.'-active')->with('mentors',User::whereHas('role', function ($q){
                $q->whereIn('name',['teacher','instructor','secretariat']);
            })->where('registerComplete',1)->where('isApproved',1)->where('isActive',1)->get());

        return view('eusahawan.user.'.$role.'-active');
    }


}
