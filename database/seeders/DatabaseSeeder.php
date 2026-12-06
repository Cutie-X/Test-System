<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = config('app.seed_admin.email');
        $adminPassword = config('app.seed_admin.password');

        if (! is_string($adminEmail) || filter_var($adminEmail, FILTER_VALIDATE_EMAIL) === false) {
            throw new \RuntimeException('Set a valid SEED_ADMIN_EMAIL before running database seeding.');
        }

        if (
            (! is_string($adminPassword) || $adminPassword === '')
            && ! User::query()->where('email', $adminEmail)->exists()
        ) {
            throw new \RuntimeException('Set SEED_ADMIN_PASSWORD before creating the seed administrator.');
        }

        $admin = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator',
                'password' => $adminPassword,
                'email_verified_at' => now(),
                'role' => 'Admin',
                'status' => User::STATUS_ACTIVE,
            ]
        );

        if ($admin->role !== 'Admin') {
            throw new \RuntimeException('SEED_ADMIN_EMAIL already belongs to a non-admin account.');
        }

        if (in_array(config('app.env'), ['local', 'testing'], true)) {
            $this->call(DummyUsersSeeder::class);
        } else {
            $this->call(DepartmentSeeder::class);
        }
    }
}
