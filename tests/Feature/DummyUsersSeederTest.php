<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DummyUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DummyUsersSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_eleven_dummy_accounts_and_is_safe_to_rerun(): void
    {
        $seeder = app(DummyUsersSeeder::class);

        $seeder->run();
        $this->assertDatabaseCount('users', 11);

        User::where('email', 'alex.morgan@example.com')
            ->update(['status' => User::STATUS_INACTIVE]);

        $seeder->run();

        $this->assertDatabaseCount('users', 11);
        $this->assertDatabaseHas('users', [
            'email' => 'alex.morgan@example.com',
            'status' => User::STATUS_INACTIVE,
        ]);
    }

    public function test_database_seeder_creates_the_admin_and_dummy_accounts(): void
    {
        config(['app.seed_admin.password' => 'ConfiguredAdminPassword123']);

        app(DatabaseSeeder::class)->run();

        $this->assertDatabaseCount('users', 12);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@example.com',
            'role' => 'Admin',
            'status' => User::STATUS_ACTIVE,
        ]);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('ConfiguredAdminPassword123', $admin->password));

        $admin->update([
            'password' => 'ChangedAdminPassword123',
            'status' => User::STATUS_INACTIVE,
        ]);
        app(DatabaseSeeder::class)->run();

        $this->assertDatabaseCount('users', 12);
        $this->assertSame(User::STATUS_INACTIVE, $admin->refresh()->status);
        $this->assertTrue(Hash::check('ChangedAdminPassword123', $admin->password));
    }

    public function test_database_seeder_requires_an_explicit_admin_password(): void
    {
        config(['app.seed_admin.password' => null]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Set SEED_ADMIN_PASSWORD');

        app(DatabaseSeeder::class)->run();
    }

    public function test_database_seeder_does_not_create_dummy_users_in_production(): void
    {
        config([
            'app.env' => 'production',
            'app.seed_admin.password' => 'ConfiguredAdminPassword123',
        ]);

        app(DatabaseSeeder::class)->run();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('departments', 3);
    }
}
