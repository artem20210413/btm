<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Создаём роли если не существуют
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $moderRole = Role::firstOrCreate(['name' => 'Moderator']);

        // Админ
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password!'), // ⚠️ поменяй на свой
            ]
        );
        $admin->assignRole($adminRole);

        // Модератор
        $moder = User::firstOrCreate(
            ['email' => 'moderator@example.com'],
            [
                'name' => 'Content Moderator',
                'password' => Hash::make('password!'), // ⚠️ поменяй на свой
            ]
        );
        $moder->assignRole($moderRole);

        // (опц.) Тестовый пользователь без ролей
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password!'),
            ]
        );
    }
}
