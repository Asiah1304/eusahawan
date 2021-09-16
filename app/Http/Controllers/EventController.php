<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\System_settings;
use  App\Models\User;
use  App\Models\Event\Event;

use  App\Models\User_roles as Roles;

class EventController extends Controller
{
    public function index(){
        return view('event.index');
    }

    public function create(){
        return view('event.create')
        ->with('programs',System_settings::where('tableName','Program Category')->get())
        ->with('participants',Roles::whereIn('name',['student','entrepreneur'])->get())
        ->with('penazirs',User::whereHas('role', function ($q){
            $q->whereIn('name',['teacher','instructor','secretariat']);
        })->get())
        ->with('expenses',System_settings::where('tableName','Budget Expenses Type')->get())
        ->with('reasons',System_settings::where('tableName','Payment Reason')->get());

    }

    public function createEvent(Request $request){

        $event =$request->validate([
            'name' => 'required',
            'seats' => 'required',
            'system_settings_id'=> 'required',
            'date_start' => 'required',
            'date_end' => 'required',
            'register_before' => 'required',
            'fee' => 'required',
            'logoimg' => 'required',
            'event_mode' => 'required',
            'location' => 'required',
            'bannerimg' => 'required',
        ]);

        $results = Event::createEvent($request);
        return $results;
    }
}
