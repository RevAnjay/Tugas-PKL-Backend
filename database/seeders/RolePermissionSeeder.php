<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $viewProducts = Permission::findByName('view products');
        $addProducts = Permission::findByName('add products');
        $editProducts = Permission::findByName('edit products');
        $removeProducts = Permission::findByName('remove products');

        $userRole = Role::findByName('user');
        $sellerRole = Role::findByName('seller');
        $moderatorRole = Role::findByName('moderator');
        $adminRole = Role::findByName('admin');

        $userRole->syncPermissions($viewProducts);
        $sellerRole->syncPermissions($viewProducts, $addProducts, $editProducts, $removeProducts);
        $moderatorRole->syncPermissions($viewProducts, $addProducts, $editProducts, $removeProducts);
        $adminRole->syncPermissions($viewProducts, $addProducts, $editProducts, $removeProducts);
    }
}
