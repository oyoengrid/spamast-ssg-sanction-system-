<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Create the system administrator account';

    public function handle(): int
    {
        $this->info('Create SPAMAST SSG System Administrator');

        $name = trim($this->ask('Admin full name'));
        $email = strtolower(trim($this->ask('Admin email address')));

        $password = $this->secret('Admin password');
        $confirmation = $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());
            return self::FAILURE;
        }

        if ($password !== $confirmation) {
            $this->error('Passwords do not match.');
            return self::FAILURE;
        }

        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            if ($existingUser->role === 'admin') {
                $this->warn('An Admin account with this email already exists.');
            } else {
                $this->error('This email is already registered with another role.');
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'account_status' => 'active',
        ]);

        $this->newLine();
        $this->info('Admin account created successfully!');
        $this->line('Email: ' . $email);
        $this->line('Role: Admin');

        return self::SUCCESS;
    }
}
