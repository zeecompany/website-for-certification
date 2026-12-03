<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Production-safe seed: role-permission matrix, platform settings and
     * the initial administrator account.
     *
     * Rich demo content (courses, jobs, certificates, payments...) is
     * available separately via:  php artisan db:seed --class=DemoDataSeeder
     */
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(SettingSeeder::class);

        $adminEmail = env('SEED_ADMIN_EMAIL', 'admin@wazifiq.com');
        $adminPassword = env('SEED_ADMIN_PASSWORD', 'ChangeMe-2026!');

        $admin = User::query()->where('email', $adminEmail)->first();

        if ($admin === null) {
            User::create([
                'name' => env('SEED_ADMIN_NAME', 'Platform Admin'),
                'username' => 'admin',
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
                'is_active' => true,
            ]);

            $this->command?->warn('Admin account created: '.$adminEmail.' — change the password immediately after first login.');
        }
    }
}