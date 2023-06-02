<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('deptName');
            $table->string('abbreviation')->nullable();
            $table->timestamps();
        });
        // Add data to the departments table
        DB::table('departments')->insert([
            ['deptName' => 'Allied Health', 'abbreviation' => 'Allied Health'],
            ['deptName' => 'Arts & Sciences and Business Management & Education', 'abbreviation' => 'ASBME'],
            ['deptName' => 'Bachelor of Science in Nursing', 'abbreviation' => 'BSN'],
            // Add more data as needed
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('departments');
    }
};