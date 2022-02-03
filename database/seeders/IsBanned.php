<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class IsBanned extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::where('isBanned','!=',1)->orWhere('isBanned','!=',0)->update(['isBanned' => 0]);
    }
}
