<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\State;
use  App\Models\Institution;
use  App\Models\Institution_status;
use Illuminate\Support\Facades\Auth;



class InstitutionController extends Controller
{
    //
    public function __construct(){
        $this->middleware('auth.lock');

    }

    public function index(){
        return view('eusahawan.institution.institution-active');
    }

    public function registerInstitution(){
        return view('eusahawan.institution.register-institution')->with('states',State::get());
    }

    public function createInstitution(Request $request){
        $validatedData =$request->validate([
            'name' => 'required',
            'address' => 'required',
            'type' => 'required',
            'state_id' => 'required',
            'region_id' => 'required',
            'postcode' => 'required',
        ]);

        $insert = Institution::create($validatedData);
        
        if($insert){
            $institution_id = $insert['_id'];
            Institution_status::create([
                'institution_id' => $institution_id,
                'created_by' => Auth::id(),
                'isApproved' => 0,

            ]);
            return back()->with('states',State::get())->with('message','Institution Successfully Registered!');
        }

    }
}
