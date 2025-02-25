<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;

class Notice extends BaseMongoModel
{
    use HasFactory;
    protected $connection = 'mongodb';
    protected $table = 'notice';

    protected $fillable = [
        'title',
        'content',
        'role',
        'start',
        'end',
    ];


    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'start' => 'datetime',
        'end' => 'datetime',
    ];
}

