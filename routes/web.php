<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LogoutController;

use App\Http\Controllers\LockController;
use App\Http\Controllers\UserController;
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
    Route::get('/institution/registration', function () { return view('eusahawan.institution.registration'); });



    Route::get('/user/{id}', [UserController::class, 'userDetail'])->name('view.user.detail'); 
    Route::get('/pending-user', function () { return view('eusahawan.user.pending'); });
    Route::get('/active-user', function () { return view('eusahawan.user.active'); });
    Route::get('/students', function () { return view('eusahawan.user.student-active'); });
    Route::get('/entreprenuers', function () { return view('eusahawan.user.entreprenuer-active'); });
    Route::get('/teachers', function () { return view('eusahawan.user.teacher-active'); });
    Route::get('/instructors', function () { return view('eusahawan.user.instructor-active'); });
    Route::get('/secretariats', function () { return view('eusahawan.user.secretariat-active'); });
    Route::get('/teachers', function () { return view('eusahawan.user.secretariat-active'); });
    Route::get('/list-users/{category}', [UserController::class, 'getUser'])->name('myeusahawan.user.list-users');

    Route::get('/list-active-user', function () { 
        $users = array( "users" =>
            array(
            "_id" =>  "1",
            "nric" =>  "930434012289",
            "roles" =>  "student",
            "email" => "test@gmail.com",
            "institution"=>  "Matrik Penang",
            "registerComplete" =>  0,
            "isActive" =>  1,
            "password" =>  "",
            "region" =>  "Tumpat",
            "state" => "Kelantan",
            "fullName" => "Test Name",
            "address" => "No. 4 Jalan Idaman 5, Taman Desa Idaman",
            "posscode" => 23453,
            "phoneNumber" => "0137658987",
            "profileImg" => "assets/img/avatars/2.jpg",
        ),
        array(
            "_id" =>  "2",
            "nric" =>  "930434012289",
            "roles" =>  "student",
            "email" => "test@gmail.com",
            "institution"=>  "Matrik Penang",
            "registerComplete" =>  0,
            "isActive" =>  1,
            "password" =>  "",
            "region" =>  "Tumpat",
            "state" => "Kelantan",
            "fullName" => "Test Namdasaddse",
            "address" => "No. 4 Jalan Idaman 5, Taman Desa Idaman",
            "posscode" => 23453,
            "phoneNumber" => "0137658987",
            "profileImg" => "assets/img/avatars/2.jpg",
        ));
        
        return DataTables::of($users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-primary" type="button" data-toggle="tooltip" data-placement="top" title="View" href="/mye-usahawan/user/{{$_id}}">
            <i class="fa fa-eye"></i>
        </a>  
        ')

        ->make(true);
        
    })->name('myeusahawan.user-active');

    Route::get('/list-pending-user', function () { 
        $users = array( "users" =>
            array(
            "_id" =>  "1",
            "nric" =>  "930434012289",
            "roles" =>  "student",
            "email" => "test@gmail.com",
            "institution"=>  "Matrik Penang",
            "registerComplete" =>  0,
            "isActive" =>  1,
            "password" =>  "",
            "region" =>  "Tumpat",
            "state" => "Kelantan",
            "fullName" => "Test Name",
            "address" => "No. 4 Jalan Idaman 5, Taman Desa Idaman",
            "posscode" => 23453,
            "phoneNumber" => "0137658987",
            "profileImg" => "assets/img/avatars/2.jpg",
        ),
        array(
            "_id" =>  "2",
            "nric" =>  "930434012289",
            "roles" =>  "student",
            "email" => "test@gmail.com",
            "institution"=>  "Matrik Penang",
            "registerComplete" =>  0,
            "isActive" =>  1,
            "password" =>  "",
            "region" =>  "Tumpat",
            "state" => "Kelantan",
            "fullName" => "Test Namdasaddse",
            "address" => "No. 4 Jalan Idaman 5, Taman Desa Idaman",
            "posscode" => 23453,
            "phoneNumber" => "0137658987",
            "profileImg" => "assets/img/avatars/2.jpg",
        ));
        
        return DataTables::of($users)
        ->escapeColumns([])
        ->addIndexColumn()
        ->addColumn('action', '
        <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="Approve" href="">
            <i class="fa fa-check"></i>
        </a>  
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="Reject" href="">
            <i class="fa fa-remove"></i>
        </a>  
        <a  class="btn btn-labeled btn-danger" type="button" data-toggle="tooltip" data-placement="top" title="Cancel" href="">
            <i class="fa fa-trash"></i>
        </a>
        ')

        ->make(true);
        
    })->name('myeusahawan.user-pending');



    // Route::get('/create',   'MenuController@create')->name('menu.menu.create');
    // Route::post('/store',   'MenuController@store')->name('menu.menu.store');
    // Route::get('/edit',     'MenuController@edit')->name('menu.menu.edit');
    // Route::post('/update',  'MenuController@update')->name('menu.menu.update');
    // Route::get('/delete',   'MenuController@delete')->name('menu.menu.delete');
});




