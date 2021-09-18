<?php

namespace App\Models\Event;

use Jenssegers\Mongodb\Eloquent\Model;
use App\Models\System_settings;
use App\Models\Event\Event_participant;
use App\Models\Event\Event_status;
use App\Models\Event\Event_expense as Expenses;
use App\Models\Event\Event_summary as Summary;
use App\Models\Event\Event_attendees as Attendees;

use App\Models\Event\Audit\Auditor_event;
use App\Models\Event\Audit\Audit_item;


use Illuminate\Http\Request;
use  App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Auth;


class Event extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'events';

    protected $fillable = [
        'system_settings_id',  #Program Category
        'name',
        'logo',
        'event_mode',
        'location',
        'bannerImg',
        'seats',
        'fee',
        'isAward',
        'register_before',
        'date_start',
        'date_end',
        
    ];

    protected $hidden = [
        'updated_at',
        'created_at'
    ];
    
    public function participants(){
        return $this->hasMany(Event_participant::class, 'event_id','_id');
 
    }

    public function status(){
        return $this->hasOne(Event_status::class, 'event_id','_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expenses::class, 'event_id','_id');
    }

    public function summary(){
        return $this->hasOne(Summary::class, 'event_id','_id');
    }

    public function attendees(){
        return $this->hasMany(Attendees::class, 'event_id','_id');
    }

    public function category(){
        return $this->hasOne(System_settings::class, '_id','system_settings_id');

    }

   
    public static function createEvent(Request $request){
       
        $event = $request->only('name' ,'event_mode' ,'location' ,'seats' ,
            'fee' ,'register_before','date_start','date_end','system_settings_id',
        );
        $event_id = $request->event_id;
        $participants = $request->participants;
        $expensestype = $request->only('expenses-type');
        $reasontype = $request->only('reasons-type');
        $expensesfee = $request->only('expenses-fee');
        $bannerImg =  $request->file('bannerimg');
        $logoImg = $request->file('logoimg');
        $isAward = ($request->exists('isAward')) ? 1 : 0;
       
        if(empty($event_id)){
            $event_id =Event::create(array_merge(['isAward'=> $isAward],$event))['_id'];
            Event_status::create(['event_id'=>$event_id , 'pending_by' => Auth::id(), 'status' => $request->status]);
        }else{
            Event::find($event_id)->update(array_merge(['isAward'=> $isAward],$event));
            Event_status::where('event_id',$event_id)->update(['pending_by' => Auth::id(), 'status' => $request->status]);    
        }


        if(!empty($event_id)){
            if($bannerImg)  DocumentController::upload_eventImg('bannerImg',$bannerImg,$event_id);
            if($logoImg)  DocumentController::upload_eventImg('logo',$logoImg,$event_id);

            if(!empty($participants)) foreach ($participants as $participant) { Event_participant::create(['event_id' => $event_id,'roles_id' => $participant ]); }
           
            for ($x = 0; $x < count($expensestype['expenses-type']) ; $x++) {
                Expenses::create(['event_id' => $event_id,
                                   'expenses_type_id' => $expensestype['expenses-type'][$x],
                                   'payment_details_id' => $reasontype['reasons-type'][$x],
                                   'expenses' => $expensesfee['expenses-fee'][$x],
                                 ]);
                                
            }
            
            if($isAward){
                $penazirans = $request->penazirans;
                $penazirs = $request->penazir;

                if(!is_null($penazirans[0])) foreach ($penazirans as $penaziran) { Audit_item::create(['event_id' => $event_id,'name' => $penaziran ]); }
                if(!empty($penazirs)) foreach ($penazirs as $penazir) { Auditor_event::create(['event_id' => $event_id,'user_id' => $penazir ]); }

            }
            
        }
      return $event_id;
    }

   

   
}

