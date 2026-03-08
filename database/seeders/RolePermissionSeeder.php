<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء الأدوار
        $admin = Role::create(['name' => 'admin']);
        $user  = Role::create(['name' => 'user']);

        // إنشاء الصلاحيات
        $permissions = [
            'create books',
            'update books',
            'delete books',
            'comment',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // إعطاء كل الصلاحيات للأدمن
        $admin->givePermissionTo(Permission::all());

        // إعطاء صلاحية التعليق فقط للمستخدم العادي
        $user->givePermissionTo('comment');
    }
}