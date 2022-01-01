<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Notice extends Model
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

