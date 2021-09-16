<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User_roles as Roles;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $roles = new Roles();
        $roles->name = 'admin';
        $roles->save();

        $roles = new Roles();
        $roles->name = 'student';
        $roles->save();

        $roles = new Roles();
        $roles->name = 'teacher';
        $roles->save();

        $roles = new Roles();
        $roles->name = 'instructor';
        $roles->save();

        $roles = new Roles();
        $roles->name = 'entrepreneur';
        $roles->save();

        $roles = new Roles();
        $roles->name = 'secretariat';
        $roles->save();
    }
}
