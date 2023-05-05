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
        Schema::create('hotel_events', function (Blueprint $table) {
            $table->id();
            $table->string('cover_photo');
            $table->string('event_name');
            $table->string('hotel_id');
            $table->string('start_date');
            $table->string('end_date');
            $table->longText('desc');

            $table->string('owner_id')->nullable();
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
        Schema::dropIfExists('hotel_events');
    }
};
