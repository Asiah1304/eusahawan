<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\Institution_status;
use App\Models\Region;
use App\Models\State;
use Helmesvs\Notify\Facades\Notify;
use Illuminate\Console\Command;

class CreateInstitutionCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'instituition:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create institutions from JSON data';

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
        // Get the JSON data from the file
        $jsonData = file_get_contents(public_path('data-sekolah.json'));

        $jsonArray = json_decode($jsonData, true);

        foreach ($jsonArray as $data) {
            $state_id = State::where('name', 'like', $data['NEGERI'])->pluck('_id')->first();
            $region_id = Region::where('state_id',$state_id)->where('name', 'like', $data['DAERAH'])->pluck('_id')->first();
            
            // Modify the data structure to match the validated data array
            $validatedData = [
                'name' => $data['NAMASEKOLAH'],
                'address' => $data['ALAMATSEKOLAH'],
                'type' => $data['JPN/YIK'],
                'state_id' => $state_id,
                'region_id' => $region_id,
                'postcode' => $data['POSKOD'],
                'nophone' => $data['NOTELEFONSEKOLAH'],
            ];

            $check_name = Institution::where('name', $validatedData['name'])->where('region_id', $validatedData['region_id'])->get();
            if (count($check_name) != 0) {
                Notify::error("The same institution name has already been created", "Alert", ["closeButton" => true]);
                continue;
            }

            $insert = Institution::create($validatedData);

            if ($insert) {
                $institution_id = $insert['_id'];
                Institution_status::create([
                    'institution_id' => $institution_id,
                    'created_by' => '63991d89b796317e033ff798',
                    'isApproved' => 1
                ]);

                Notify::success("Successfully registered your institution.", "Success", ["closeButton" => true]);
            }
        }
    }
}
