<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class User_roles extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $connection = 'mongodb';
    protected $fillable = [
        'user_id',
        'roles',
        'email',
        'registerComplete',
        'isActive',
    ];

    public function dashboard($roles){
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

    public function accountstatus($id){
        $user = User::where('id',$id)->first();
        $status = $user->registerComplete;

       return $status;
    }

}
