<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\State;

class InstitutionController extends Controller
{
    //

    public function index(){
        return view('eusahawan.institution.institution-active');

    }

    public function createInstitution(){
        return view('eusahawan.institution.register-institution')->with('states',State::get());

    }
}
