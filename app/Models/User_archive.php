<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

use App\Models\User;

use App\Models\User_roles as Roles;
use App\Models\Company_positions as Positions;
use App\Models\Company as Company;



use App\Models\Institution;
use App\Models\Grade;


class User_archive extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'user_archives';

    protected $fillable = [
        'user_id',
        'institution_id',
        'year',
        'grade',
        'positions_id',
        'company_id',
        'roles_id'
       
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
    ];

    public function user(){
        return $this->belongsTo(User::class,'_id','user_id');
    }


    public function role()
    {
        return $this->hasOne(Roles::class, '_id','roles_id');
    }

    public function position()
    {
        return $this->hasOne(Positions::class, '_id','positions_id');
    }


    public function institution(){
        return $this->hasOne(Institution::class, '_id','institution_id');
    }

    public function company(){
        return $this->hasOne(Company::class,'_id', 'company_id');
    }

    public function grade(){
        return $this->hasOne(Grade::class, '_id', 'grade_id');
    }

}
