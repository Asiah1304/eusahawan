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

    public function getDistricts(Request $request)
    {
        // Retrieve the state parameter from the query string
        $state = $request->query('state');
        $stateid = State::where('name',$state)->first();
    
        // Check if the state parameter is provided
        if ($stateid->_id) {
            // Fetch districts that belong to the specified state
            $districts = Region::where('state_id', $stateid->_id)
                                ->orderBy('name', 'asc')
                                ->select('_id', 'name')
                                ->get();
        } else {
            // Fetch all districts if no state is specified
            $districts = Region::orderBy('name', 'asc')
                                ->select('_id', 'name')
                                ->get();
        }
    
        // Return the districts as JSON
        return response()->json($districts);
    }
    

    public function getStates()
    {
        $states = State::orderBy('name', 'asc')->select('name')->get();
        return response()->json($states);
    }
  
}
