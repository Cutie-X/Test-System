<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\StudentEmployee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummyUsersSeeder extends Seeder
{
    private const USERS = [
        ['name' => 'Alex Morgan', 'email' => 'alex.morgan@example.com', 'role' => 'Admin', 'status' => User::STATUS_ACTIVE],
        ['name' => 'Jamie Chen', 'email' => 'jamie.chen@example.com', 'role' => 'Student', 'status' => User::STATUS_ACTIVE, 'lastname' => 'Chen', 'middlename' => 'L.', 'department' => 'CCS'],
        ['name' => 'Taylor Rivera', 'email' => 'taylor.rivera@example.com', 'role' => 'Student', 'status' => User::STATUS_ACTIVE, 'lastname' => 'Rivera', 'department' => 'COE'],
        ['name' => 'Jordan Patel', 'email' => 'jordan.patel@example.com', 'role' => 'Employee', 'status' => User::STATUS_ACTIVE, 'lastname' => 'Patel', 'employee_id' => 'EMP-1001', 'department' => 'CCS'],
        ['name' => 'Casey Brooks', 'email' => 'casey.brooks@example.com', 'role' => 'Student', 'status' => User::STATUS_INACTIVE, 'lastname' => 'Brooks', 'department' => 'CBA'],
        ['name' => 'Morgan Lee', 'email' => 'morgan.lee@example.com', 'role' => 'Employee', 'status' => User::STATUS_ACTIVE, 'lastname' => 'Lee', 'employee_id' => 'EMP-1002', 'department' => 'COE'],
        ['name' => 'Riley Santos', 'email' => 'riley.santos@example.com', 'role' => 'Student', 'status' => User::STATUS_ACTIVE, 'lastname' => 'Santos', 'department' => 'CCS'],
        ['name' => 'Avery Kim', 'email' => 'avery.kim@example.com', 'role' => 'Admin', 'status' => User::STATUS_ACTIVE],
        ['name' => 'Quinn Davis', 'email' => 'quinn.davis@example.com', 'role' => 'Student', 'status' => User::STATUS_INACTIVE, 'lastname' => 'Davis', 'department' => 'CBA'],
        ['name' => 'Skyler Cruz', 'email' => 'skyler.cruz@example.com', 'role' => 'Employee', 'status' => User::STATUS_ACTIVE, 'lastname' => 'Cruz', 'employee_id' => 'EMP-1003', 'department' => 'CBA'],
        ['name' => 'Drew Wilson', 'email' => 'drew.wilson@example.com', 'role' => 'Student', 'status' => User::STATUS_ACTIVE, 'lastname' => 'Wilson', 'department' => 'COE'],
    ];

    public function run(): void
    {
        $this->call(DepartmentSeeder::class);

        foreach (self::USERS as $user) {
            $profile = collect($user)->only(['employee_id', 'department'])->all();
            $account = collect($user)->except(['employee_id', 'department'])->all();

            $createdUser = User::firstOrCreate(
                ['email' => $user['email']],
                [
                    ...$account,
                    'password' => Str::random(40),
                    'email_verified_at' => now(),
                ],
            );

            if ($profile !== []) {
                $department = Department::query()->where('code', $profile['department'])->firstOrFail();

                StudentEmployee::updateOrCreate(
                    ['user_id' => $createdUser->id],
                    [
                        'employee_id' => $profile['employee_id'] ?? null,
                        'department_id' => $department->id,
                    ],
                );
            }
        }
    }
}
