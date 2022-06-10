<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Protune_status extends Model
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
