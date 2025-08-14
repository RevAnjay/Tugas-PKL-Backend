<?php

namespace Database\Seeders;

use App\Enums\PermissionRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (PermissionRole::values() as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
