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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('courseName');
            $table->foreignId('department_id')->constrained();
            $table->string('abbreviation')->nullable();
            $table->timestamps();
        });

        // Add data to the courses table
        DB::table('courses')->insert([
            ['courseName' => 'Bachelor of Science in Pharmacy', 'department_id' => 1, 'abbreviation' => 'BS Pharm'],
            ['courseName' => 'Bachelor in Medical Laboratory Science', 'department_id' => 1, 'abbreviation' => 'BS MLS'],

            ['courseName' => 'AB Theology', 'department_id' => 2, 'abbreviation' => 'AB Theo'],
            ['courseName' => 'Bachelor of Science in Pscyhology', 'department_id' => 2, 'abbreviation' => 'BS Psych' ],
            ['courseName' => 'Bachelor of Science in Information Technology', 'department_id' => 2, 'abbreviation' => 'BSIT'],
            ['courseName' => 'Bachelor of Secondary Education', 'department_id' => 2, 'abbreviation' => 'BSED'],
            ['courseName' => 'Bachelor of Early Childhood Education', 'department_id' => 2, 'abbreviation' => 'BECEd'],
            ['courseName' => 'Bachelor of Science in Business Administration', 'department_id' => 2, 'abbreviation' => 'BSBA'],
            ['courseName' => 'Bachelor of Science in Hotel & Restaurant Management', 'department_id' => 2, 'abbreviation' => 'BSHRM'],
            
            ['courseName' => 'BSN', 'department_id' => 3, 'abbreviation' => 'BSN'],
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
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });
    }
};
