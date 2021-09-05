<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LogoutController;

use App\Http\Controllers\LockController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

use App\Http\Controllers\FilterController;

use App\Http\Controllers\FileTransferController;


use App\Http\Middleware\AuthLock;

use Illuminate\Support\Facades\Auth;

use Yajra\DataTables\Facades\DataTables;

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
Route::post('/login/admin', [LoginController::class, 'LoginAdmin'])->name('admin-login'); 


Route::get('/sign-up', [RegisterController::class, 'Registration'])->name('sign-up');
Route::post('/register', [RegisterController::class, 'Register'])->name('register');
Route::get('/buipa/register',[RegisterController::class, 'registerAdmin'])->name('register-admin');


Route::post('/signout', [LogoutController::class, 'signOut'])->name('signout');

Route::get('/forgot-password', [ForgotPasswordController::class, 'forgotPassword'])->name('forgotPassword');
Route::post('forget-password', [ForgotPasswordController::class, 'submitForgetPassword'])->name('forget.password.post'); 
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');


Route::get('/account-pending', function () { return view('user.accountPending');})->name('account-pending');

Route::get('/get-region', [UserController::class, 'getRegion']);


Route::middleware(['auth'])->group(function () {

    Route::get('/home', [UserController::class, 'index'])->name('home'); 
    Route::get('/user-profile', [UserController::class, 'profile'])->name('profile'); 
    Route::get('/lock-screen', [LockController::class, 'locked'])->withoutMiddleware('auth.lock')->name('login.locked');
    Route::post('login/locked', [LockController::class, 'unlock'])->withoutMiddleware('auth.lock')->name('login.unlock');
    Route::post('/test/{id}', [UserController::class, 'updateProfile'])->name('update.profile'); 
});

Route::get('/filter-user', [FilterController::class, 'filterUser'])->middleware('auth')->name('filter-user');

Route::prefix('/mye-usahawan')->group(function () { 


Route::middleware(['auth'])->middleware('can:isAdmin')->group(function () {
    Route::get('/pending-user', [AdminController::class, 'pendingUser'])->name('eusahawan.user.pending'); 
    Route::get('/list-pending-user', [AdminController::class, 'listPendingUser'])->name('myeusahawan.user-pending'); 
    Route::get('/admin-action/{action}/{id}', [AdminController::class, 'AdminActionUser'])->name('myeusahawan.admin-action'); 

    Route::get('/students', [AdminController::class, 'activeUsers'])->name('eusahawan.active.student');
    Route::get('/entrepreneurs', [AdminController::class, 'activeUsers'])->name('eusahawan.active.entrepreneur');
    Route::get('/instructors', [AdminController::class, 'activeUsers'])->name('eusahawan.active.instructor'); 
    Route::get('/secretariats', [AdminController::class, 'activeUsers'])->name('eusahawan.active.secretariat'); 
    Route::get('/teachers', [AdminController::class, 'activeUsers'])->name('eusahawan.active.teacher'); 

    Route::get('/list-active-user/{category}', [AdminController::class, 'listUsers'])->name('myeusahawan.user.list-users');





});
    
    
    Route::get('/institution/registration', function () { return view('eusahawan.institution.registration'); });



    Route::get('/user/{id}', [UserController::class, 'userDetail'])->name('view.user.detail'); 
    
    Route::get('/active-user', function () { return view('eusahawan.user.active'); });
   
    // Route::get('/list-users/{category}', [UserController::class, 'getUser'])->name('myeusahawan.user.list-users');

    // Route::get('/list-active-user', function () { 
        
        
    //     return DataTables::of($users)
    //     ->escapeColumns([])
    //     ->addIndexColumn()
    //     ->addColumn('action', '
    //     <a  class="btn btn-labeled btn-primary" type="button" data-toggle="tooltip" data-placement="top" title="View" href="/mye-usahawan/user/{{$_id}}">
    //         <i class="fa fa-eye"></i>
    //     </a>  
    //     ')

    //     ->make(true);
        
    // })->name('myeusahawan.user-active');

    // Route::get('/create',   'MenuController@create')->name('menu.menu.create');
    // Route::post('/store',   'MenuController@store')->name('menu.menu.store');
    // Route::get('/edit',     'MenuController@edit')->name('menu.menu.edit');
    // Route::post('/update',  'MenuController@update')->name('menu.menu.update');
    // Route::get('/delete',   'MenuController@delete')->name('menu.menu.delete');
});




