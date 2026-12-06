<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_share_the_same_layout_and_navigation(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('auth-page', false)
            ->assertSee('Student &amp; Employee Portal', false)
            ->assertSee('action="'.route('process_login').'"', false)
            ->assertSee('href="'.route('register').'"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('auth-page', false)
            ->assertSee('Student &amp; Employee Portal', false)
            ->assertSee('action="'.route('register.store').'"', false)
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_authenticated_users_are_redirected_away_from_login_and_registration(): void
    {
        $user = User::factory()->create();
        $department = Department::factory()->create();

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($user)
            ->post(route('register.store'), [
                'name' => 'Another',
                'lastname' => 'Account',
                'email' => 'another.account@example.com',
                'department_id' => $department->id,
                'password' => 'StrongPassword123',
                'password_confirmation' => 'StrongPassword123',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseCount('users', 1);
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_creates_an_active_student_with_a_profile(): void
    {
        $department = Department::factory()->create();

        $this->post(route('register.store'), [
            'name' => 'New',
            'lastname' => 'Student',
            'middlename' => 'M.',
            'email' => 'new.student@example.com',
            'department_id' => $department->id,
            'password' => 'StrongPassword123',
            'password_confirmation' => 'StrongPassword123',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'new.student@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('Student', $user->role);
        $this->assertSame(User::STATUS_ACTIVE, $user->status);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'lastname' => 'Student',
            'middlename' => 'M.',
        ]);
        $this->assertDatabaseHas('student_employees', [
            'user_id' => $user->id,
            'department_id' => $department->id,
        ]);
    }
}
