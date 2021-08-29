<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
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



Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'Login'])->name('user-login'); 
Route::get('/buipa/login', [LoginController::class, 'adminLogin'])->name('adminLogin');

Route::post('/login/admin', [AuthController::class, 'LoginAdmin'])->name('admin-login'); 

Route::get('/sign-up', [RegisterController::class, 'Registration'])->name('sign-up');
Route::post('/register', [RegisterController::class, 'Register'])->name('register');
Route::get('/lock-screen', [LoginController::class, 'locked'])->name('lock-screen');



Route::post('/signout', [AuthController::class, 'signOut'])->name('signout');
Route::get('/forgot-password', [ForgotPasswordController::class, 'forgotPassword'])->name('forgotPassword');


Route::get('/user-profile', [AuthController::class, 'profile'])->middleware('auth')->name('profile'); 
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard'); 


Route::get('/home', function () { return view('dashboard.homepage'); });
Route::get('/user-profile', function () { return view('user.userProfile'); });

// Route::get('login/locked', [AuthController::class, 'locked'])->middleware('auth')->name('login.locked');
// Route::post('login/locked', [AuthController::class, 'unlock'])->name('login.unlock');

Route::prefix('/mye-usahawan')->group(function () { 
    Route::get('/institution-registration', function () { return view('eusahawan.institution.registration'); });
    // Route::get('/create',   'MenuController@create')->name('menu.menu.create');
    // Route::post('/store',   'MenuController@store')->name('menu.menu.store');
    // Route::get('/edit',     'MenuController@edit')->name('menu.menu.edit');
    // Route::post('/update',  'MenuController@update')->name('menu.menu.update');
    // Route::get('/delete',   'MenuController@delete')->name('menu.menu.delete');
});




