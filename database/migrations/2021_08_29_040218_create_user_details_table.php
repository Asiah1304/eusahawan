<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->int('user_id');
            $table->int('state_id');
            $table->int('region_id');
            $table->string('fullName');
            $table->date('dateofbirth');
            $table->string('education')->nullable();
            $table->text('address');
            $table->int('postcode');
            $table->int('phoneNumber');
            $table->string('profileImg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_details');
    }
}
