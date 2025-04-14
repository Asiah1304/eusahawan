<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;

class Certificate extends BaseMongoModel
{
    protected $connection = 'mongodb';
    protected $table = 'certificate';

    protected $fillable = [
        'employee_name', 'employee_position'
    ];


    protected $hidden = [
        'created_at',
        'updated_at'
    ];


}
