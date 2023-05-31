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
        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('studentId')->constrained('users');
            $table->foreignId('eventId')->constrained('events');
            $table->time('timeIn');
            $table->time('timeOut')->nullable();
            $table->integer('totalFine');
            $table->string('fineStatus');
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
        Schema::table('fines', function (Blueprint $table) {
            $table->dropForeign(['studentId']);
            $table->dropColumn('studentId');
            $table->dropForeign(['eventId']);
            $table->dropColumn('eventId');
        });
        Schema::dropIfExists('fines');
    }
};
