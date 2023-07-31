<?php

namespace App\Console\Commands;

use App\Models\Event\Event_attendance;
use App\Models\Event\Event_attendees;
use App\Models\User;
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
        $jsonData = file_get_contents(public_path('data-event-attendance-1.json'));
        $data = json_decode($jsonData, true);

        foreach ($data as $datac) {
            $user_id = User::where('nric', $datac['NRIC'])->pluck('_id')->first();

            $attendance = new Event_attendees();
            $attendance->event_id = $datac['event'];
            $attendance->user_id = $user_id;
            $attendance->status = 'approve';
            $attendance->save();
        }
    }
}
