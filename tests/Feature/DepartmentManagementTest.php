<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_department_with_a_code(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)
            ->post(route('departments.store'), [
                'code' => 'CCS',
                'collegename' => 'College of Computer Studies',
                'description' => 'Computer science programs.',
            ])
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseHas('departments', [
            'code' => 'CCS',
            'collegename' => 'College of Computer Studies',
        ]);

        $this->actingAs($admin)
            ->get(route('departments.index'))
            ->assertOk()
            ->assertSee('CCS');
    }

    public function test_department_code_must_be_unique(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        Department::factory()->create(['code' => 'CCS']);

        $this->actingAs($admin)
            ->post(route('departments.store'), [
                'code' => 'CCS',
                'collegename' => 'Another College',
            ])
            ->assertSessionHasErrors('code');

        $this->assertDatabaseCount('departments', 1);
    }
}
