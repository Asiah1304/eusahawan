<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;

class State extends BaseMongoModelongoModel
{
    protected $connection = 'mongodb';

    protected $fillable = [
        'name',
    ];


    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function regions()
    {
        return $this->hasMany(Region::class, 'state_id', '_id');
    }

}
