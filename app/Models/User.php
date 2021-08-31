<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Auth\User as Authenticatable;
use App\Models\User_roles as Roles;
use App\Models\User_details as Details;


use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\LockableTrait;


class User extends Authenticatable
{
    use LockableTrait;
    protected $connection = 'mongodb';

   
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'nric',
        'password',
        'roles_id',
        'institution_id',
        'email',
        'lockout_time',
        'registerComplete',
        'isActive',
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

    public function role()
    {
        return $this->hasOne(Roles::class, '_id','roles_id');
    }

    public function details(){
        return $this->hasOne(Details::class,'user_id','_id');
    }

    public static function dashboard($roles){
        switch($roles){
            case 'student':
            case 'instructor':
                return 'dashboard_first';
                break;
            case 'entrepreneur':
            case 'teacher':
            case 'secretariat':
                return 'dashboard_second';
                break;
            case 'admin':
                return 'dashboard_admin';
                break;
            default:
                return 'errors.404';
                break;
        }
    }
    public static function profile($roles){
        switch($roles){
            case 'student':
            case 'instructor':
                return 'profile-student';
                break;
            case 'entrepreneur':
            case 'teacher':
            case 'secretariat':
                return 'profile-entrepreneur';
                break;
            case 'admin':
                return 'profile_admin';
                break;
            default:
                return 'errors.404';
                break;
        }
    }
   
}
