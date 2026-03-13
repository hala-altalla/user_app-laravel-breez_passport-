<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Seeder\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;



class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admine@test.com',
            'password' => bcrypt('password'),
            'active'=> true ,
        ]);
        $admin->assignRole('admin');

        $user = User::create([
            'name' => 'API User',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'active' =>true,
        ]);
        $user->guard_name = 'api';
        $user->assignRole('user');
    }
}
