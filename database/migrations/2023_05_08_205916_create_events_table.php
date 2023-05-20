<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('eventName');
            $table->string('eventVenue');
            $table->date('eventDate');
            $table->time('eventTimeStart', 0); // Specify the column length as 0 to store time without seconds
            $table->time('eventTimeEnd', 0); // Specify the column length as 0 to store time without seconds
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('events');
    }
};
