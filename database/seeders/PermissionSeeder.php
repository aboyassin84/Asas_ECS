<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Support\Permissions\PermissionRegistry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PermissionSeeder extends Seeder
{
    public function run(PermissionRegistry $registry): void
    {
        foreach ($registry->storedPermissions() as $name => $attributes) {
            Permission::updateOrCreate(['name' => $name], $attributes);
        }

        Cache::forget('app_permission_gates');
    }
}
