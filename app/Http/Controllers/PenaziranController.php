<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PenaziranController extends Controller
{

    public function __construct()
    {
       $this->middleware('auth');
    }


    public function index(){
        return view('report.penaziran.index');
    }
}
