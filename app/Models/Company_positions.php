<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;

class Company_positions extends BaseMongoModel
{
    protected $connection = 'mongodb';
    protected $table = 'company_positions';


    protected $fillable = [
        'name',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
    ];



}
