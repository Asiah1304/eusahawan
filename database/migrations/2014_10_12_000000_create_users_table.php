<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::create('users', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('nric');
        //     $table->int('roles_id');
        //     $table->int('institution_id')->nullable();
        //     $table->string('email');
        //     $table->boolean('registerComplete')->default(0);
        //     $table->boolean('isActive')->default(0);
        //     $table->boolean('isApproved')->default(0);
        //     $table->string('password');
        //     $table->timestamp('email_verified_at')->nullable();
        //     $table->rememberToken();
        //     $table->timestamps();
        // });


        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
