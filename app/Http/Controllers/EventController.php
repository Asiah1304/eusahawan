<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\System_settings;
use  App\Models\User;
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
        ->with('expenses',System_settings::where('tableName','Budget Expenses Type')->get());
    }
}
