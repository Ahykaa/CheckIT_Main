<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    public function run()
    {
        $user = User::create([
            'firstName' => 'OSA',
            'lastName' => 'Admin',
            'email' => 'bcsscouncil07@gmail.com',
            'idNum' => '908098',
            'password' => bcrypt('$uper@admin'),
            'gender' => 'female',
            'yrlvl' => null,
            'department_name' => null,
            'course_name' => null,
        ]);

        $adminRole = Role::create(['name' => 'admin']);

        $permissions = Permission::pluck('id')->all();

        $adminRole->syncPermissions($permissions);

        $user->assignRole($adminRole);
    }
}
