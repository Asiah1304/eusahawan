<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\User;
use App\Models\User_archive;
use App\Models\User_details;
use App\Models\User_roles;
use Illuminate\Console\Command;

class RegisterStudentCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'register:student';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Insert data student from JSON Data';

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
        $jsonData = file_get_contents(public_path('data-pelajar.json'));
        $students = json_decode($jsonData, true);

        foreach ($students as $data) {

            $student = User_roles::where('name', 'student')->first();

            $user = User::where([
                ['nric', '=', $data['NOKADPENGENALAN']],
                ['roles_id', '=', $student->_id],
            ])->first();

            $institution = Institution::where('name', $data['NAMASEKOLAH'])->first();

            if ($user == null) {
                $user = User::create([
                    'nric' => $data['NOKADPENGENALAN'],
                    'roles_id' => $student->_id,
                    'grade_id' => 4,
                    'year' => (int)$data['SESI'],
                    'institution_id' => $institution->_id,
                    'phoneNumber' => $data['NOTELEFON'],
                    'email' => $data['EMAIL'],
                    'isActive' => 1,
                    'registerComplete' => 1,
                    'isApproved' => 1,
                    'isBanned' => 0,
                    'lockout_time' => 0,
                    // 'password' => Hash::make($data['password'])
                ]);

                User_details::create([
                    'fullName' => strtoupper($data['NAMAPELAJAR']),
                    'user_id' => $user->_id,
                    'address' => strtoupper($data['NAMASEKOLAH']),
                    'state_id' => $institution->state_id,
                    'region_id' => $institution->region_id,
                    'postcode' => $institution->postcode,
                ]);

                User_archive::create([
                    'institution_id' => $institution->_id,
                    'user_id' => $user->_id,
                    'year' => (int)$data['SESI'],
                    'roles_id' => $student->_id,
                    'grade_id' => 4,
                ]);

                $this->info("Successfully create user."); 
            } else {
                $this->error("User already exists!");
            }
        }
    }
}
