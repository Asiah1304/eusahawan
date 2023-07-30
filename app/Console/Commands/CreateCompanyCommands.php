<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Company_positions;
use App\Models\Company_product;
use App\Models\Institution;
use App\Models\System_settings;
use App\Models\User;
use App\Models\User_archive;
use App\Models\User_details;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CreateCompanyCommands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:company';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create company from json data';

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
        $jsonData = file_get_contents(public_path('data-usahawan-company.json'));
        $companies = json_decode($jsonData, true);

        foreach ($companies as $datac) {
            $user_id = User::where('nric', $datac['NRIC'])->pluck('_id')->first();
            $details = User_details::where('user_id',$user_id)->first();
            $sector = System_settings::where('tableName','Service Sector')->where('name', $datac['settings'])->first();

            if (empty($sector)) {
                // If no matching record is found, create a new record with the given attributes.
                $newSettings = new System_settings();
                $newSettings->tableName = 'Service Sector';
                $newSettings->name = $datac['settings'];
                $newSettings->save();
                // Use the _id of the newly created record
                $system_settings_id = $newSettings->_id;
            } else {
                // Use the _id of the existing record
                $system_settings_id = $sector->_id;
            }

            $company = [
                'name' => $datac['name'],
                'phoneNumber' => $datac['phoneNumber'],
                'system_settings_id'  => $system_settings_id,
                'email' => $datac['email'],
                'state_id' => $details->state_id,
                'region_id' => $details->region_id,
                'postcode' => $details->postcode,
                'address' => $details->address,
                'SSMNo' => $datac['SSMNo'],
                'dateEstablished' => '01/01/2022'
            ];

            $year =  Carbon::createFromFormat('d/m/Y', $company['dateEstablished'])->format('Y');

            $data = array(
                'user_id' => $user_id,
                'isApproved' => 1,
                'isActive' => 1,
                'isRegistered' => 1,
            );

            if (Company::where(['user_id' => $user_id])->first()) {
                $companydetails = Company::where(['user_id' => $user_id])->update($company);
            } else {
                $companydetails = Company::create(array_merge($data, $company, ['year' => (int)$year]));
                $userUpdate = User::findOrFail($user_id)->update(['company_id' => $companydetails->_id]);
            }

            $products = $datac['product'];
            $brand = $datac['product'];
            $description = $datac['product'];
            $sijil = '';

            $companydetails1 = Company::where(['user_id' => $user_id])->first();
            $this->info($companydetails1->_id);
            $result = Company_product::create([
                'company_id' => $companydetails1->_id,
                'name' => $products,
                'brand' => $brand,
                'description' => $description,
                'sijil' => $sijil
            ]);
            // $company_id = Company::where('name', $data['NAMASYARIKAT'])->pluck('_id')->first();
            // $institution_id = User::where('nric', $data['NOKADPENGENALAN'])->pluck('institution_id')->first();
            // $year = "2022";
            // $position_id = Company_positions::where('name', $data['JAWATAN'])->pluck('_id')->first();

            // if ($user_id) {
            //         $usr = User::where(['institution_id' => $institution_id, '_id' => $user_id, 'year' => (int)$year])->update(['company_id' => $company_id, 'positions_id' => $position_id] );
            //         $user_archive = User_archive::where(['institution_id' => $institution_id, 'user_id' => $user_id, 'year' => (int)$year])->update(['company_id' => $company_id, 'positions_id' => $position_id]);
            //     User_archive::where(['institution_id' => $institution_id, 'year' => (int)$year])->whereNot('user_id', $user_id)->update(['company_id' => "", 'positions_id' => '']);
            //     User::where(['institution_id' => $institution_id, 'year' => (int)$year])->whereNot('_id', $user_id)->update(['company_id' => "", 'positions_id' => '']);
            //     $this->info("Successfully added");
            // } else {
            //     $this->error("No user selected");
            // }
            // $institution = Institution::where('name', $data['sekolah'])->first();

            // $user = User::where('roles_id', '617a07af5b8df0611c35c8b3')->where('institution_id', $institution->_id)->first();
            // $year =  '2022';

            // $company = array(
            //     'name' => $data['name'],
            //     'phoneNumber' => $data['phoneNumber'],
            //     'system_settings_id'  => $data['system_settings_id'],
            //     'email' => 'required',
            //     'state_id' => $institution->state_id,
            //     'region_id' => $institution->region_id,
            //     'postcode' => $institution->postcode,
            //     'address' => $institution->address,
            //     'dateEstablished' => $year,
            // );
            

            // $data = array(
            //     'institution_id' => $institution->_id,
            //     'isApproved' => 0,
            //     'isActive' => 1,
            //     'isRegistered' => 1,
            //     'SSMNo' => ''
            // );

            // $currentCompany = $user->institution->companies->where('year', Carbon::now()->year)->first();
            // if ((int)$year != Carbon::now()->year) {
            //     $companydetails = $currentCompany;
            //     $this->error("Invalid Establishment Date");
            // } else {
            //     if ($currentCompany) {
            //         $companydetails = Company::where(['institution_id' => $user->institution->_id, '_id' => $currentCompany->_id])->update(array_merge($company, $data, ['year' => (int)$year]));
            //         $this->info("Successfully update company details.");
            //     } else {
                    // $companydetails = Company::create(array_merge($company, $data, ['year' => (int)$year]));
                    // $this->info("Successfully create company details.");
                // }
            // }
        }
    }
}
