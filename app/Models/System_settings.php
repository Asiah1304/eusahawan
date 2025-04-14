<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;


class System_settings extends BaseMongoModel
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $table = 'system_settings';

    protected $fillable = [
        'name',
        'tableName'
    ];


    protected $hidden = [
        'updated_at'
    ];
}
