<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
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
    return view('auth.login');
});



Route::get('dashboard', [AuthController::class, 'dashboard']); 
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::get('/buipa/login', [AuthController::class, 'adminLogin'])->name('adminLogin');
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgotPassword');

Route::post('/login', [AuthController::class, 'Login'])->name('post-login'); 
Route::get('/sign-up', [AuthController::class, 'Registration'])->name('sign-up');
// Route::post('registration', [AuthController::class, 'Registration'])->name('register'); 
Route::get('signout', [AuthController::class, 'signOut'])->name('signout');
