<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;

class Protune_status extends BaseMongoModel
{
    protected $connection = 'mongodb';
    protected $table = 'protune_status';

    protected $fillable = [
        'isClosed',
       
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
    ];
}
