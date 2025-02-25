<?php

namespace App\Models;
use App\Models\User;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;


class Grade extends Model
{
    use HasFactory;
    
    protected $connection = 'mongodb';
    protected $table = 'grades';


    protected $fillable = [
        'name',
    ];


    protected $hidden = [
        'created_at',
        'updated_at' 
    ];


    // public function user()
    // {
    //     return $this->belongsTo(User::class, '_id','grade_id');
    // }

}
