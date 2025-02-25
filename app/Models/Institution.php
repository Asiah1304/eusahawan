<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;
use App\Models\State;
use App\Models\Region;
use App\Models\Institution_status;
use App\Models\Company;
use App\Models\User;





class Institution extends BaseMongoModel
{
    use HasFactory;
    protected $connection = 'mongodb';

    protected $fillable = [
        'name',
        'state_id',
        'region_id',
        'type',
        'postcode',
        'address',
        'nophone'
    ];


    protected $hidden = [
        'created_at',
        'updated_at'
    ];


    public function state()
    {
        return $this->hasOne(State::class, '_id','state_id');
    }

    public function region()
    {
        return $this->hasOne(Region::class, '_id','region_id');
    }

    public function status(){
        return $this->hasOne(Institution_status::class,'institution_id','_id');
    }

    public function companies(){
        return $this->hasMany(Company::class,'institution_id', '_id');
    }

    public function users(){
        return $this->hasMany(User::class,'institution_id', '_id');
    }
}
