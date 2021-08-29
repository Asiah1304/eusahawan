<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    //
    public function forgotPassword()
    {
        if(!Auth::check()) return view('auth.forgotPassword');
        else return redirect('home');
    }
}
