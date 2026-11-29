<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin 
                            {--name= : Administrator name}
                            {--email= : Administrator email}
                            {--password= : Administrator password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or update an administrative user account securely';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Administrator name', 'Maha Divta Sembiring');
        $email = $this->option('email') ?: (env('ADMIN_EMAIL') ?: $this->ask('Administrator email'));
        $password = $this->option('password') ?: (env('ADMIN_PASSWORD') ?: $this->secret('Administrator password (min 8 chars)'));

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            if (! $this->confirm("User with email [{$email}] already exists. Update password?", true)) {
                $this->info('Operation cancelled.');

                return self::SUCCESS;
            }

            $existingUser->update([
                'name' => $name,
                'password' => Hash::make($password),
            ]);

            $this->info("Administrator [{$email}] password updated successfully.");

            return self::SUCCESS;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]);

        $this->info("Administrator [{$email}] created successfully.");

        return self::SUCCESS;
    }
}
