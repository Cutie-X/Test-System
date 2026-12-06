<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\StudentEmployee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentEmployeeRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_profile_and_department_relationships_are_connected(): void
    {
        $department = Department::factory()->create();
        $user = User::factory()->create([
            'role' => 'Employee',
            'lastname' => 'Doe',
            'middlename' => 'Smith',
        ]);
        $profile = StudentEmployee::query()->create([
            'user_id' => $user->id,
            'employee_id' => 'EMP-001',
            'department_id' => $department->id,
        ]);

        $this->assertTrue($user->studentEmployee->is($profile));
        $this->assertTrue($profile->user->is($user));
        $this->assertTrue($profile->department->is($department));
        $this->assertTrue($department->studentEmployees->contains($profile));
    }
}
