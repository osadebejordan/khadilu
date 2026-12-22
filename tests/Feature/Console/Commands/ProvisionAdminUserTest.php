<?php

namespace Tests\Feature\Console\Commands;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProvisionAdminUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_administrator_can_be_provisioned_from_the_terminal(): void
    {
        $password = 'a-long-private-password';

        $this->artisan('app:provision-admin')
            ->expectsQuestion('Full name', 'Shop Owner')
            ->expectsQuestion('Username', 'OWNER')
            ->expectsQuestion('Email address (optional)', 'owner@example.test')
            ->expectsQuestion('Password', $password)
            ->expectsQuestion('Confirm password', $password)
            ->expectsOutputToContain('First administrator account created successfully.')
            ->assertSuccessful();

        $admin = User::query()->where('username', 'owner')->firstOrFail();

        $this->assertModelExists($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check($password, $admin->password));
    }

    public function test_existing_administrator_prevents_provisioning_another_account(): void
    {
        User::query()->create([
            'username' => 'existing-admin',
            'full_name' => 'Existing Admin',
            'password' => 'already-hashed-by-cast',
            'role' => 'admin',
        ]);

        $this->artisan('app:provision-admin')
            ->expectsOutputToContain('An administrator already exists.')
            ->assertFailed();

        $this->assertSame(1, User::query()->count());
    }

    public function test_mismatched_password_confirmation_does_not_create_an_account(): void
    {
        $this->artisan('app:provision-admin')
            ->expectsQuestion('Full name', 'Shop Owner')
            ->expectsQuestion('Username', 'owner')
            ->expectsQuestion('Email address (optional)', '')
            ->expectsQuestion('Password', 'a-long-private-password')
            ->expectsQuestion('Confirm password', 'a-different-private-password')
            ->expectsOutputToContain('The password field confirmation does not match.')
            ->assertFailed();

        $this->assertSame(0, User::query()->count());
    }

    public function test_default_database_seeder_does_not_create_an_administrator(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseMissing('users', ['role' => 'admin']);
        $this->assertDatabaseHas('categories', ['name' => 'Smartphone']);
    }
}
