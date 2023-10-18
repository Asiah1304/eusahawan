<?php

namespace App\Console\Commands;

use App\Models\Region;
use App\Models\State;
use App\Models\User;
use App\Models\User_details;
use App\Models\User_roles;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class RegisterEntrepreneurCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'register:entrepreneur';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Insert data entrepreneur from json data';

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
        // $jsonData = file_get_contents(public_path('data-entreprenuer.json'));
        // $usahawan = json_decode($jsonData, true);

        // foreach ($usahawan as $data) {
        //     $usahawan = User_roles::where('name', 'entrepreneur')->first();

        //     $user = User::where([
        //         ['nric', '=', $data['NoMyKad']],
        //         ['roles_id', '=', $usahawan->_id],
        //     ])->first();

        //     $state_id = State::where('name', 'like', $data['Negeri'])->pluck('_id')->first();
        //     $region_id = Region::where('state_id', $state_id)->where('name', 'like', $data['Daerah'])->pluck('_id')->first();


        //     // $user_details = User_details::create([
        //     //     'user_id' => $user->_id,
        //     //     'fullName' => strtoupper($data['Nama']), 
        //     //     'phoneNo' => strtoupper($data['NoTelefon']), 
        //     //     'state_id' => $state_id,
        //     //     'region_id' => $region_id,
        //     //     'postcode' => strtoupper($data['Poskod']), 
        //     //     'address' => strtoupper($data['AlamatSyarikat'])
        //     // ]);


        //     // if ($user == null) {
        //     //     if (in_array($usahawan->name, ["entrepreneur"])) {
        //     //         $user = User::create([
        //     //             'nric' => $data['NoMyKad'],
        //     //             'email' => $data['Emel'],
        //     //             'phoneNumber' => $data['NoTelefon'],
        //     //             'roles_id' => $usahawan->_id,
        //     //             'isActive' => 0,
        //     //             'registerComplete' => 0,
        //     //             'isApproved' => 0,
        //     //             'isBanned' => 0,
        //     //             'lockout_time' => 0,
        //     //             'password' => Hash::make($data['NoMyKad'])
        //     //         ]);
        //     //         $this->info("Successfully create user."); 
        //     //     } else {
        //     //         $this->error("The registration is unsuccessful!");
        //     //     }
        //     // } else {
        //     //     $this->error("User already exists!");
        //     // }
        // }
        // Get all users
        $users = User::all();

        foreach ($users as $user) {
            // Remove any non-numeric characters from the NRIC attribute
            $user->nric = preg_replace('/[^0-9]/', '', $user->nric);
            $user->save();
        }

        $this->info('NRIC attribute cleaned up for all users.');
    }
}
