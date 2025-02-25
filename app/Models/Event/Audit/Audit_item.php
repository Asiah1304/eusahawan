<?php

namespace App\Models\Event\Audit;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;
use App\Models\Event\Event;

class Audit_item extends BaseMongoModel
{
    use HasFactory;
    protected $connection = 'mongodb';
    protected $table = 'audit_item';

    protected $fillable = [
        'event_id',
        'name',  
    ];

    protected $hidden = [
        'updated_at',
        'created_at'
    ];
    
    public function event(){
        return $this->belongsTo(Event::class, 'event_id', '_id');
    }

    
}
