<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_current_account_and_department_counts(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'lastname' => 'User',
            'role' => 'Admin',
        ]);
        User::factory()->create([
            'role' => 'Student',
            'status' => User::STATUS_ACTIVE,
        ]);
        User::factory()->create([
            'role' => 'Student',
            'status' => User::STATUS_INACTIVE,
        ]);
        User::factory()->create([
            'role' => 'Employee',
            'status' => User::STATUS_ACTIVE,
        ]);
        Department::factory()->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Welcome, Admin User')
            ->assertSeeInOrder([
                'Total accounts',
                '4',
                'Active accounts',
                '3',
                'Students',
                '2',
                'Employees',
                '1',
                'Departments',
                '1',
            ])
            ->assertSee(route('users.index'), false)
            ->assertSee(route('departments.index'), false);
    }

    public function test_student_dashboard_shows_only_their_own_account_details(): void
    {
        $department = Department::factory()->create([
            'collegename' => 'Student Department',
        ]);
        $student = User::factory()->create([
            'name' => 'Taylor',
            'lastname' => 'Student',
            'role' => 'Student',
        ]);
        $student->studentEmployee()->create([
            'department_id' => $department->id,
        ]);
        User::factory()->create([
            'name' => 'Private',
            'lastname' => 'Account',
            'role' => 'Employee',
        ]);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Welcome, Taylor Student')
            ->assertSee('Student Department')
            ->assertDontSee('Total accounts')
            ->assertDontSee('Private Account');
    }
}
