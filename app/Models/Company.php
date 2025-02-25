<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;
use App\Models\State;
use App\Models\Region;
use App\Models\System_settings;
use App\Models\Company_product;
use App\Models\Institution;
use App\Models\User_archive;





/**
 * During registration
 *  institution_id, isActive == 0, 
 *  !institution_id, isActive == 1
 * 
 *  Secretariat approval is isActive == 1
 * 
 * 
 * 
 */

class Company extends BaseMongoModel
{
    use HasFactory;
    protected $connection = 'mongodb';
    protected $table = 'company';

    protected $fillable = [
        'user_id',
        'name',
        'year',
        'system_settings_id',
        'email',
        'phoneNumber',
        'state_id',
        'region_id',
        'institution_id',
        'postcode',
        'address',
        'dateEstablished',
        'SSMNo',
        'isActive',
        'isApproved',
        'isRegistered'
    ];


    protected $hidden = [
        'updated_at',
        'created_at'
    ];


    public function state()
    {
        return $this->hasOne(State::class, '_id','state_id');
    }

    public function region()
    {
        return $this->hasOne(Region::class, '_id','region_id');
    }

    public function sector()
    {
        return $this->hasOne(System_settings::class, '_id','system_settings_id');
    }

    public function product()
    {
        return $this->hasMany(Company_product::class, '_id','company_id');
    }

    public function institution(){
        return $this->hasOne(Institution::class, '_id', 'institution_id');

    }

    public function userarchives()
    {
        return $this->hasMany(User_archive::class, 'company_id', '_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'company_id', '_id');
    }
}