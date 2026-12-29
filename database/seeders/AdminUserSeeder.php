<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('alphawave.admin.email');
        $password = config('alphawave.admin.password') ?: Str::password(16, symbols: false);

        // firstOrCreate: re-running the seeders must never reset a password that is already in use.
        $admin = User::query()->firstOrCreate(['email' => $email], ['name' => 'مدير النظام', 'password' => $password]);

        if ($admin->wasRecentlyCreated && ! config('alphawave.admin.password')) {
            $this->command?->warn("Admin login: {$email} / {$password}  (shown once, save it now)");
        }

        $admin->assignRole('super_admin');
    }
}
