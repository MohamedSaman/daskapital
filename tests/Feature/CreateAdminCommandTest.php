<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_does_not_create_any_user(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, User::count());
    }

    public function test_seeder_does_not_change_an_existing_user(): void
    {
        $user = User::factory()->create(['password' => 'original-password-123']);
        $hash = $user->password;

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::count());
        $this->assertSame($hash, $user->fresh()->password);
    }

    public function test_command_creates_a_verified_admin_with_a_hashed_password(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Name', 'Site Admin')
            ->expectsQuestion('Email', 'admin@daskapitalpng.com')
            ->expectsQuestion('Password', 'a-long-secret-pass')
            ->expectsQuestion('Confirm password', 'a-long-secret-pass')
            ->assertSuccessful();

        $user = User::where('email', 'admin@daskapitalpng.com')->firstOrFail();

        $this->assertSame('Site Admin', $user->name);
        $this->assertNotNull($user->email_verified_at);
        $this->assertNotSame('a-long-secret-pass', $user->password);
        $this->assertTrue(Hash::check('a-long-secret-pass', $user->password));
    }

    public function test_command_rejects_an_existing_email_and_leaves_that_user_unchanged(): void
    {
        // In a real terminal the prompt asks again; under test an invalid answer ends the command.
        $existing = User::factory()->create(['email' => 'taken@daskapitalpng.com']);
        $hash = $existing->password;

        $this->artisan('admin:create')
            ->expectsQuestion('Name', 'Second Admin')
            ->expectsQuestion('Email', 'taken@daskapitalpng.com')
            ->expectsOutputToContain('The email has already been taken.')
            ->assertFailed();

        $this->assertSame(1, User::count());
        $this->assertSame($hash, $existing->fresh()->password);
        $this->assertSame($existing->name, $existing->fresh()->name);
    }

    public function test_command_rejects_a_short_password_or_a_mismatched_confirmation(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Name', 'Site Admin')
            ->expectsQuestion('Email', 'admin@daskapitalpng.com')
            ->expectsQuestion('Password', 'short')
            ->expectsOutputToContain('at least 12 characters')
            ->assertFailed();

        $this->artisan('admin:create')
            ->expectsQuestion('Name', 'Site Admin')
            ->expectsQuestion('Email', 'admin@daskapitalpng.com')
            ->expectsQuestion('Password', 'a-long-secret-pass')
            ->expectsQuestion('Confirm password', 'a-different-pass')
            ->expectsOutputToContain('The passwords do not match.')
            ->assertFailed();

        $this->assertSame(0, User::count());
    }
}
