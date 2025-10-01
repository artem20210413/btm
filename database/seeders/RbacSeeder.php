<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // Права
        $perms = [
            'manage users',
            'manage roles',
            'manage products',
            'manage categories',
            'manage posts',
            'view leads',
            'manage leads',
        ];
        foreach ($perms as $p) { Permission::firstOrCreate(['name' => $p]); }

        // Роли
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $moder = Role::firstOrCreate(['name' => 'Moderator']);

        // Назначаем права
        $admin->givePermissionTo(Permission::all());
        $moder->givePermissionTo(['manage products','manage categories','manage posts','view leads']);

        // Пример назначения роли пользователю
        // User::first()->assignRole('Admin');
    }
}
