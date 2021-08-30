<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\LockController;

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Middleware\AuthLock;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('login');
});



    Route::get('/lock-screen', [LockController::class, 'locked'])->middleware('auth')->name('login.locked');
    Route::post('login/locked', [LockController::class, 'unlock'])->name('login.unlock');




Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'Login'])->name('user-login'); 
Route::get('/buipa/login', [LoginController::class, 'adminLogin'])->name('adminLogin');

Route::post('/login/admin', [AuthController::class, 'LoginAdmin'])->name('admin-login'); 

Route::get('/sign-up', [RegisterController::class, 'Registration'])->name('sign-up');
Route::post('/register', [RegisterController::class, 'Register'])->name('register');



Route::post('/signout', [AuthController::class, 'signOut'])->name('signout');
Route::get('/forgot-password', [ForgotPasswordController::class, 'forgotPassword'])->name('forgotPassword');


Route::get('/user-profile', [AuthController::class, 'profile'])->middleware('auth')->name('profile'); 
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard'); 


Route::get('/home', function () { return view('dashboard.homepage'); });

Route::prefix('/mye-usahawan')->group(function () { 
    Route::get('/institution-registration', function () { return view('eusahawan.institution.registration'); });
});




