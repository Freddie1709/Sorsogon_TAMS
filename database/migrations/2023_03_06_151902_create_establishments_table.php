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
        Schema::create('establishments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('owner_id')->nullable();
            $table->string('logo')->nullable();
            $table->string('hotel_name');
            $table->string('address')->nullable();
            $table->string('municipality')->nullable();
            $table->string('province')->nullable();
            $table->string('est_date')->nullable();
            $table->string('rooms')->nullable();
            $table->string('isAccredited')->default(0);
            $table->string('verified')->default(0);
            $table->string('license_no')->nullable();
            $table->longText('desc')->nullable();
            $table->string('status')->nullable();
            $table->string('manager')->nullable();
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
        Schema::dropIfExists('establishments');
    }
};
