<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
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
    return view('auth.login');
});



Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::get('/buipa/login', [AuthController::class, 'adminLogin'])->name('adminLogin');




Route::post('/login', [AuthController::class, 'Login'])->name('user-login'); 
Route::post('/login/admin', [AuthController::class, 'LoginAdmin'])->name('admin-login'); 

Route::get('/sign-up', [AuthController::class, 'Registration'])->name('sign-up');
Route::post('/register', [AuthController::class, 'Register'])->name('register');
Route::get('/lock-screen', [AuthController::class, 'lockScreen'])->name('lock-screen');

Route::post('/signout', [AuthController::class, 'signOut'])->name('signout');
Route::get('/account-pending', function () { return view('user.accountPending');})->name('account-pending');

Route::get('/profile', [AuthController::class, 'profile'])->middleware('auth')->name('profile'); 
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard'); 

Route::get('/test', function () { return view('dashboard.homepage'); });
Route::get('/user-profile', function () { return view('user.userProfile'); });

Route::prefix('/mye-usahawan')->group(function () { 
    Route::get('/institution/registration', function () { return view('eusahawan.institution.registration'); });



    Route::get('/user/pending', function () { return view('eusahawan.user.pending'); });
    Route::get('/user/active', function () { return view('eusahawan.user.active'); });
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
        ));
        
        return DataTables::of($users)
        ->escapeColumns([])
        ->make(true);
        
    })->name('myeusahawan.user.active');

    // Route::get('/create',   'MenuController@create')->name('menu.menu.create');
    // Route::post('/store',   'MenuController@store')->name('menu.menu.store');
    // Route::get('/edit',     'MenuController@edit')->name('menu.menu.edit');
    // Route::post('/update',  'MenuController@update')->name('menu.menu.update');
    // Route::get('/delete',   'MenuController@delete')->name('menu.menu.delete');
});




