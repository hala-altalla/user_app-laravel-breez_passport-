<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{

    public function run(): void
    {
        $viewUsersPermission = Permission::create(['name' => 'view-users' , 'guard_name'=>'web' ]);
        $editUsersPermission = Permission::create(['name' => 'edit-users',  'guard_name' => 'web']);
        $updateProfilePermission = Permission::create(['name' => 'update-profile' , 'guard_name'=>'api' ]);
        $uploadAvatarPermission = Permission::create(['name' => 'upload-avatar' , 'guard_name'=>'api' ]);

        $adminRole = Role::create(['name' =>'admin' , 'guard_name'=>'web']);
        $userRole = Role::create(['name'  =>'user'   ,'guard_name'=>'api']);

        $adminRole->givePermissionTo($viewUsersPermission);
        $adminRole->givePermissionTo($editUsersPermission);
        $userRole->givePermissionTo($updateProfilePermission);
        $userRole->givePermissionTo($uploadAvatarPermission);
    }
}
