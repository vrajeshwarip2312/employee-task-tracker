<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $employee = Role::firstOrCreate(['name' => 'Employee']);

        // Permissions
        $permissions = [
            'create tasks',
            'assign tasks',
            'view tasks',
            'update tasks',
            'log work',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Assign permissions
        $manager->givePermissionTo(Permission::all());
        $employee->givePermissionTo(['view tasks', 'log work']);
    }
}
