<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PermissionSeeder extends Seeder
{
    /**
     * صلاحيات المنظومة الحالية (وحدات مثل الموارد / المخازن).
     * لا يحذف الصلاحيات القديمة — احذفها يدوياً من اللايف بعد التشغيل.
     */
    public const NAMES = [
        'منظومة',
        'المدير',
        'الموارد',
        'المخازن',
        'التقارير',
        'إضافة',
        'تعديل',
        'حذف',
    ];

    public function run(): void
    {
        foreach (self::NAMES as $name) {
            Permission::firstOrCreate(['name' => $name]);
        }

        $ids = Permission::query()->whereIn('name', self::NAMES)->pluck('id');

        User::query()
            ->where('role', 'admin')
            ->get()
            ->each(fn (User $user) => $user->permissions()->syncWithoutDetaching($ids));

        Cache::forget('app_permission_gates');
    }
}
