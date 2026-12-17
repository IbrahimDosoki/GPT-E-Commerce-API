<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'products.view',
            'products.create',
            'products.update',
            'products.delete',

            'categories.manage',

            'orders.view',
            'orders.update',

            'users.view',
            'users.manage',

            'reports.view',
            'brands.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'manager',
            'guard_name' => 'web',
        ]);

        $customer = Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'web',
        ]);

        $support = Role::firstOrCreate([
            'name' => 'support',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions($permissions);

        $manager->syncPermissions([
            'products.view',
            'products.create',
            'products.update',
            'categories.manage',
            'orders.view',
            'orders.update',
            'reports.view',
        ]);

        $customer->syncPermissions([
            'products.view',
            'orders.view',
        ]);

        $support->syncPermissions([
            'orders.view',
            'users.view',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
