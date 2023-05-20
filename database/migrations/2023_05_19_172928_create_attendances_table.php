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
            $table->bigInteger('studentId');
            $table->datetime('timeIn');
            $table->datetime('timeOut')->nullable();
            $table->foreignId('eventId')->constrained('events');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['eventId']);
            $table->dropColumn('eventId');
        });
        Schema::dropIfExists('attendances');
    }
}