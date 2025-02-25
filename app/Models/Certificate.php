<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Certificate extends Model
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
