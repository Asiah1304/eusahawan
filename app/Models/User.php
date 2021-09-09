<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Auth\User as Authenticatable;
use App\Models\User_roles as Roles;
use App\Models\User_details as Details;
use App\Models\User_occupation;

use App\Models\Institution;
use App\Models\Company;
use App\Models\Document_upload;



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
        'isApproved',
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

    public function occupation(){
        return $this->hasOne(User_occupation::class,'user_id','_id');
    }

    public function institution(){
        return $this->hasOne(institution::class, '_id','institution_id');
    }

    public function company(){
        return $this->hasOne(Company::class,'user_id','_id');
    }   


    public static function deleteRecord($id){
       
        User::find($id)->delete();
        Details::where('user_id',$id)->delete();
        return true;

    }

    public function nricFile(){
        return $this->hasOne(Document_upload::class, 'refer_id', '_id');
    }
   
}
