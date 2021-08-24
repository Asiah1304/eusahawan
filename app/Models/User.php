<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $connection = 'mongodb';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'identity_card',
        'phone',
        'roles',
        'status',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function dashboard($roles){
        switch($roles){
            case 'student':
            case 'instructor':
                return 'dashboardFirst';
                break;
            case 'entrepreneur':
            case 'teacher':
            case 'secretariat':
                return 'dashboardSecond';
                break;
            case 'admin':
                return 'dashboardAdmin';
                break;
            default:
                return 'errors.404';
                break;

        }
    }

    public function accountStatus($id){
        $user = User::where('id',$id)->first();
        $status = $user->status;
        $messages ='';
        if($status == 1) $messages = 'Please Complete Your Profile information';
        elseif ($status == 2) $messages = 'Your Account is pending for Approval From Admin';

        return ['status_code' => $status, 'msg' => $messages];
    }
}
