<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\State;
use  App\Models\System_settings;

class CompanyController extends Controller
{
    public function index(){
        return view('user.company')
        ->with('states',State::get())
        ->with('sectors',System_settings::where('tableName','Service Sector')->get());       
    }

    public function create(){

        return view('user.company')
        ->with('states',State::get())
        ->with('sectors',System_settings::where('tableName','Service Sector')->get());
    }
}
