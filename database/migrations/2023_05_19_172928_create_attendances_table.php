<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendancesTable extends Migration
{
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('studentId');
            $table->foreign('studentId')->references('idNum')->on('users');
            $table->datetime('timeIn');
            $table->datetime('timeOut')->nullable();
            $table->unsignedBigInteger('eventId')->nullable();
            $table->foreign('eventId')->references('id')->on('events');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
}