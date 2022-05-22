<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\User; 
use App\Models\Verify_email; 
use App\Models\User_details as UserDetails; 
use Carbon\Carbon;
use DB;



class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function (){
            $now = Carbon::now();
            $users = User::where([['registerComplete',"=", 0],['updated_at','<', Carbon::now()->subDays(3)]])->get();

            if($users){
                foreach ($users as $user){
                  $verifyEmail = DB::table('verify_emails')->where('email', $user->email)->delete();
                }
                
            }

            User::where([['registerComplete',"=", 0],['updated_at','<', Carbon::now()->subDays(3)]])->delete();
            

        })->everyFiveMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
