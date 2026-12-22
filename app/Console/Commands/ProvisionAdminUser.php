<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('app:provision-admin')]
#[Description('Create the first administrator account from the terminal')]
class ProvisionAdminUser extends Command
{
    public function handle(): int
    {
        if (User::query()->where('role', 'admin')->exists()) {
            $this->error('An administrator already exists. This command can only provision the first administrator.');

            return self::FAILURE;
        }

        $attributes = [
            'full_name' => trim((string) $this->ask('Full name')),
            'username' => Str::lower(trim((string) $this->ask('Username'))),
            'email' => trim((string) $this->ask('Email address (optional)')) ?: null,
            'password' => (string) $this->secret('Password'),
            'password_confirmation' => (string) $this->secret('Confirm password'),
        ];

        $validator = Validator::make($attributes, [
            'full_name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'password_confirmation' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::query()->create([
            'full_name' => $attributes['full_name'],
            'username' => $attributes['username'],
            'email' => $attributes['email'],
            'password' => $attributes['password'],
            'role' => 'admin',
        ]);

        $this->info('First administrator account created successfully.');

        return self::SUCCESS;
    }
}
