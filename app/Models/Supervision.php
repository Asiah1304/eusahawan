<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;

class Supervision extends BaseMongoModelongoModel
{
    use HasFactory;
    protected $fillable = [
        'mentor_id',
        'mentee_id',
    ];


    public function mentor(){
        return $this->hasOne(User::class, '_id', 'mentor_id');
    }

    public function mentee(){
        return $this->hasOne(User::class, '_id', 'mentee_id');
    }


}
