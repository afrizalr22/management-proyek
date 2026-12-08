<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions([
            'view-any users',
            'view users',
            'create users',
            'update users',
            'view-any clients',
            'view clients',
            'create clients',
            'update clients',
            'delete clients',
            'view quotations',
            'view invoices',
        ]);

        $owner = Role::findByName('owner', 'web');

        foreach (['create clients', 'update clients', 'delete clients'] as $permission) {
            $owner->revokePermissionTo($permission);
        }
    }
}