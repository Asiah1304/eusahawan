<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
#use  App\Models\User_roles as User;


class UserController extends Controller
{
    //
    public function register_role(){

         User::create([
           'name' => 'student'
        ]);
        User::create([
            'name' => 'teacher'
         ]);
         User::create([
            'name' => 'instructor'
         ]);
         User::create([
            'name' => 'entreprenuer'
         ]);
        return User::create([
            'name' => 'secretariat'
         ]);
    }
}
