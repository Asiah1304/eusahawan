<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;
use App\Models\Event\Event;
use App\Models\User;
use App\Models\Event\Audit\Audit_mark;


class Event_attendees extends Model
{
    use HasFactory;
    protected $connection = 'mongodb';
    protected $table = 'event_attendees';

    protected $fillable = [
        'event_id',
        'user_id',  
        'isPresent', 
        'status',
    ];

    protected $hidden = [
        'updated_at',
        'created_at'
    ];

    public function event(){
        return $this->belongsTo(Event::class, 'event_id', '_id');
    }


    public function participant(){
        return $this->hasOne(User::class, '_id', 'user_id');
    }

    public function markStatus(){
        return $this->hasOne(Audit_mark::class, 'user_id', 'user_id');
    }
}
