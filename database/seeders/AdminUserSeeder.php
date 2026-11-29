<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        $name = env('ADMIN_NAME', 'Maha Divta Sembiring');

        if (empty($email) || empty($password)) {
            $this->command->warn('ADMIN_EMAIL and/or ADMIN_PASSWORD environment variables are not set in .env.');
            $this->command->info('You can create an administrator anytime using: php artisan make:admin');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info("Administrator [{$email}] configured successfully.");
    }
}
