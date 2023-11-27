<?php

namespace App\Console\Commands;

use App\Models\Event\Event;
use App\Models\Event\Event_attendance;
use App\Models\Event\Event_attendees;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class InsertAttendance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'insert:attendance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $events = Event::all();
        foreach ($events as $key => $event) {
            $event->date_start = Carbon::parse($event->date_start)->startOfDay();
            $event->date_end = Carbon::parse($event->date_end)->startOfDay();
            $event->register_before = Carbon::parse($event->register_before)->startOfDay();
            $event->save();
        }
    }
}
