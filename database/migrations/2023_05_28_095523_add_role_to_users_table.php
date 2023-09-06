<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student');
            $table->string('position')->nullable();
        });

        $user = new User();
        $user->firstName = 'OSA';
        $user->lastName = 'Adviser';
        $user->idNum = '889899';
        $user->email = 'bcsscouncil07@gmail.com';
        $user->password = bcrypt('@dmin889899');
        $user->gender = ' ';
        $user->yrlvl = ' ';
        $user->department_name = ' ';
        $user->course_name = ' ';
        $user->role = 'admin';
        $user->position = 'adviser';
        $user->save();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'position']);
        });
    }
};