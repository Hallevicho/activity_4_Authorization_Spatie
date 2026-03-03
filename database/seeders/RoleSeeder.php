<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $admin = Role::create(['name' => 'admin']);
        $user = Role::create(['name' => 'user']);

        Permission::create(['name' => 'edit articles']);
        Permission::create(['name' => 'delete articles']);

        $admin->givePermissionTo(['edit articles', 'delete articles']);
        $user->givePermissionTo('edit articles');
    }
}