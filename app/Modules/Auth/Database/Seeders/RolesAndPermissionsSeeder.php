<?php

namespace Modules\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'users.view', 'users.create', 'users.update', 'users.delete',
            'geography.view', 'geography.create', 'geography.update', 'geography.delete',
            'categories.view', 'categories.create', 'categories.update', 'categories.delete',
            'attractions.view', 'attractions.create', 'attractions.update', 'attractions.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
        $editor->syncPermissions([
            'geography.view', 'geography.create', 'geography.update',
            'categories.view', 'categories.create', 'categories.update',
            'attractions.view', 'attractions.create', 'attractions.update',
        ]);
    }
}