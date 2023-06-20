<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\User;
use App\Models\User_archive;
use App\Models\User_details;
use App\Models\User_roles;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CreateTeacherCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'teacher:register';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Register teacher from json data';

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
        $jsonData = file_get_contents(public_path('data-guru.json'));
        $teachers = json_decode($jsonData, true);

        foreach ($teachers as $data) { {
                $teacher = User_roles::where('name', 'teacher')->first();

                $user = User::where([
                    ['nric', '=', $data['NOKADPENGENALAN']],
                    ['roles_id', '=', $teacher->_id],
                ])->first();

                // $user->isActive = 1;
                // $user->registerComplete = 1;
                // $user->isApproved = 1;
                // $user->save();

                // $this->sendVerifyEmail($user->email, $user->roles_id);

                // $institution_id = Institution::where('name', $data['NAMASEKOLAH'])->pluck('_id')->first();

                // if ($user == null) {
                //     $user = User::create([
                //         'nric' => $data['NOKADPENGENALAN'],
                //         'email' => $data['EMAIL'],
                //         'roles_id' => $teacher->_id,
                //         'institution_id' => $institution_id,
                //         'year' => 2022,
                //         'phoneNumber' => $data['NOTELEFON'],
                //         'isActive' => 0,
                //         'registerComplete' => 0,
                //         'isApproved' => 0,
                //         'isBanned' => 0,
                //         'lockout_time' => 0,
                //     ]);

                //     User_details::create([
                //         'fullName' => strtoupper($data['NAMAPELAJAR']),
                //         'user_id' => $user->_id,
                //         'address' => '',
                //         'state_id' => '',
                //         'region_id' => '',
                //         'postcode' => '',
                //     ]);

                //     User_archive::create([
                //         'institution_id' => $institution_id,
                //         'user_id' => $user->_id,
                //         'year' => 2022,
                //         'roles_id' => $teacher->_id,
                //     ]);

                //     // Notify::success("Successfully create user. Email verification was sent.", "Success",["closeButton" => true]);
                //     $this->sendVerifyEmail($user->email, $user->roles_id);
                //     //  return redirect("/mye-usahawan/teachers");
                // } else {
                //     $this->error("User already exists!");
                // }
            }
        }
    }

    private function sendVerifyEmail($email, $roles_id)
    {

        $verify = DB::table('verify_emails')
            ->where([
                'email' => $email,
                'role_id' => $roles_id
            ])
            ->first();

        if ($verify) {
            $updated_at = $verify['updated_at'];
            $updated_at_time = Carbon::Parse($updated_at)->addMinutes(15);
        }

        if (!$verify) {
            $token = Str::random(64);

            $verify = DB::table('verify_emails')->insert([
                'email' => $email,
                'role_id' => $roles_id,
                'token' => $token,
                'updated_at' => Carbon::now()->toDateTimeString(),
                'created_at' => Carbon::now()->toDateTimeString(),
            ]);

            Mail::send('email.verifyemail', ['token' => $token], function ($message) use ($email) {
                $message->to($email);
                $message->subject('Verify email');
            });
        } else if ($updated_at_time < Carbon::now()) {


            $token = $verify['token'];

            DB::table('verify_emails')->where('_id', $verify['_id'])
                ->update(['updated_at' => Carbon::now()->toDateTimeString()]);
            Mail::send('email.verifyemail', ['token' => $token], function ($message) use ($email) {
                $message->to($email);
                $message->subject('Verify email');
            });
        }

        $this->info("Email verification was sent.");
    }
}
