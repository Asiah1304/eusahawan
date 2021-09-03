<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;


class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //selangor
        $region = new Region();
        $region->name = 'Gombak';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();

        $region = new Region();
        $region->name = 'Hulu Langat';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();

        $region = new Region();
        $region->name = 'Petaling';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();

        $region = new Region();
        $region->name = 'Sepang';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();

        $region = new Region();
        $region->name = 'Sabak Bernam';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();

        $region = new Region();
        $region->name = 'Klang';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();

        $region = new Region();
        $region->name = 'Kuala Langat';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();


        $region = new Region();
        $region->name = 'Hulu Selangor';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();

        $region = new Region();
        $region->name = 'Kuala Selangor';
        $region->state_id = '612f719671cff733dc1c3c2f';
        $region->save();
    }
}
