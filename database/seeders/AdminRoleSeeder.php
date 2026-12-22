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
            // User Management
            'view-any users',
            'view users',
            'create users',
            'update users',
            'delete users',

            // Client
            'view-any clients',
            'view clients',
            'create clients',
            'update clients',
            'delete clients',

            // Quotation and Invoice
            'view quotations',
            'view invoices',
        ]);

        $owner = Role::findByName('owner', 'web');

        foreach ([
            'create users',
            'update users',
            'delete users',
            'create clients',
            'update clients',
            'delete clients',
        ] as $permission) {
            $owner->revokePermissionTo($permission);
        }
    }
}