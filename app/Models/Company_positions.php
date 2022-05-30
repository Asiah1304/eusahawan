<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Company_positions extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'company_positions';


    protected $fillable = [
        'name',
        'remaining'
       
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
    ];



}
