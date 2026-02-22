<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;
use App\Models\Event\Event;
use App\Models\Event\Event_attendance;
use App\Models\User;
use App\Models\Event\Audit\Audit_mark;


class Event_attendees extends BaseMongoModel
{
    use HasFactory;
    protected $connection = 'mongodb';
    protected $table = 'event_attendees';

    protected $fillable = [
        'event_id',
        'user_id',  
        'status',
        'receipt_file',
        'isPresent'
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

    public function attendance(){
        return $this->hasMany(Event_attendance::class, 'user_id', 'user_id');
    }

    public function auditStatus(){
        return $this->hasOne(Audit_mark::class, 'attendees_id', '_id');
    }

    public function eventAttendance($eventId, $qr_id)
    {
        return $this->hasMany(Event_attendance::class, 'user_id', 'user_id')
        ->where('event_id', $eventId)->where('qr_id', $qr_id);
    }

}
