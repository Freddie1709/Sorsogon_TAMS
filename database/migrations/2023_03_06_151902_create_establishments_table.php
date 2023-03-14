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
            $table->bigInteger('owner_id');
            $table->string('logo')->nullable();
            $table->string('hotel_name');
            $table->string('address');
            $table->string('municipality');
            $table->string('province');
            $table->string('est_date');
            $table->string('rooms');
            $table->string('isAccredited')->default(0);
            $table->string('license_no')->nullable();
            $table->longText('desc')->nullable();
            $table->longText('status')->nullable();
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
