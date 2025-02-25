<?php

namespace App\Models;

use App\Models\Event\Event;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseMongoModel;

class Document_event extends BaseMongoModel
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $tableName = 'document_events';


        #type : General, private and certificate
        # General : admin
        # private : users
        # certificate : admin for events

        protected $fillable = [
            'event_id',
            'document_id',
            'role',
        ];
    
        protected $hidden = [
            'updated_at'
        ];

        public function document(){
            return $this->belongsTo(Document_upload::class, 'document_id', '_id');
    
        }

        public function event(){
            return $this->belongsTo(Event::class, 'event_id', '_id');
    
        }
}
