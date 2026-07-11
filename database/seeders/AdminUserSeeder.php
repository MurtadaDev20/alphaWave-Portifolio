<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@alphawave.tech'],
            [
                'name' => 'مدير النظام',
                'password' => 'Admin@12345',
            ],
        );

        $admin->assignRole('super_admin');
    }
}
