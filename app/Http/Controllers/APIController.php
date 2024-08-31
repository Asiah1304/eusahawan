<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\State;
use App\Models\System_settings;
use Illuminate\Http\Request;
use Hash;
use Session;
use Illuminate\Support\Facades\Auth;


class APIController extends Controller
{
    public function getSectors()
    {
        $sectors = System_settings::where('tableName', 'Service Sector')->orderBy('name', 'asc')->select('name')->get();
        return response()->json($sectors);
    }

    public function getDistricts()
    {
        $districts = Region::orderBy('name', 'asc')->select('_id','name')->get();
        return response()->json($districts);
    }

    public function getStates()
    {
        $states = State::orderBy('name', 'asc')->select('name')->get();
        return response()->json($states);
    }
  
}
