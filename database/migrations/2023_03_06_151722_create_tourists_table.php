<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tourists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('age')->nullable();
            $table->string('type');
            $table->string('country')->nullable();
            $table->string('continent')->nullable();
            $table->string('hotel')->nullable();
            $table->string('owner_id')->nullable();
            $table->string('manager')->nullable();
            $table->string('id_type')->nullable();
            $table->string('id_no')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('purpose')->nullable();
            $table->string('check_in')->nullable();
            $table->string('check_in_time')->nullable();
            $table->string('check_out')->nullable();
            $table->string('check_out_time')->nullable();
            $table->string('days')->nullable();
            $table->string('companion_of')->nullable();
            $table->string('municipality')->nullable();
            $table->string('checked_out')->nullable();
            $table->string('created')->nullable();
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
        Schema::dropIfExists('tourists');
    }
};
