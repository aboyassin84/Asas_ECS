<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Permission;



class UserSeeder extends Seeder
{
    public function run()
    {
        // إنشاء المستخدم الأول مع الصلاحيات
        $user = User::create([
            'name' => 'Aboyassin',
            'email' => 'aboyassin.coding@gmail.com',
            'password' => '1234567891',
            'status' => 'active',
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->call(PermissionSeeder::class);
        $user->permissions()->sync(Permission::pluck('id'));

        // إضافة المستخدمين الآخرين بدون صلاحيات
        $users = [
            [
                'id' => 2,
                'name' => 'مصطفى',
                'email' => 'mustafa@highpeaksco.com',
                'password' => '$2y$12$yCqiLMw/xLVFBAGu6dGI7OEbCQUwrpbQZ2ynrQkprYRi6bggtZezi',
                'status' => 'active',
                'role' => 'employee',
                'created_at' => '2025-03-07 14:27:19',
                'updated_at' => '2025-03-07 14:27:19',
            ],

        ];

        User::insert($users);
    }
}