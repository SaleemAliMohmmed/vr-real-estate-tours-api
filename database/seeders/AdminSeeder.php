<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Create the admin user if it does not exist yet.
     *
     * Credentials come from ADMIN_EMAIL / ADMIN_PASSWORD in .env. When no
     * password is configured a strong random one is generated and shown once.
     * Re-running the seeder never overwrites an existing admin's password.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');

        if (User::where('email', $email)->exists()) {
            $this->command->info("Admin user {$email} already exists, password unchanged.");
            return;
        }

        $configured = env('ADMIN_PASSWORD');
        $password = $configured ?: Str::password(20);

        User::create([
            'name'     => env('ADMIN_NAME', 'مدير النظام'),
            'email'    => $email,
            'password' => $password,
        ]);

        $this->command->info('✅ Admin user created.');
        $this->command->line("   Email    : {$email}");

        if (! $configured) {
            $this->command->line("   Password : {$password}");
            $this->command->warn('   ⚠️  Generated password shown once. Store it safely or set ADMIN_PASSWORD in .env.');
        }
    }
}
