<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_management_defaults_to_the_active_users_table(): void
    {
        $this->actingAsAdmin();

        $activeUser = User::factory()->create([
            'name' => 'Visible Active User',
            'status' => User::STATUS_ACTIVE,
        ]);
        $inactiveUser = User::factory()->create([
            'name' => 'Hidden Inactive User',
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('Active Users')
            ->assertSee('<option value="Student"', false)
            ->assertSee('<option value="Employee"', false)
            ->assertSee('<option value="Admin"', false)
            ->assertDontSee('id="createEmployeeId"', false)
            ->assertSee($activeUser->name)
            ->assertSeeInOrder([$activeUser->name, $activeUser->email, 'Active'])
            ->assertSee('Inactive Users')
            ->assertDontSee($inactiveUser->name);
    }

    public function test_user_management_can_display_the_inactive_users_table(): void
    {
        $this->actingAsAdmin();

        $activeUser = User::factory()->create([
            'name' => 'Hidden Active User',
            'status' => User::STATUS_ACTIVE,
        ]);
        $inactiveUser = User::factory()->create([
            'name' => 'Visible Inactive User',
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->get(route('users.index', ['status' => User::STATUS_INACTIVE]))
            ->assertOk()
            ->assertSee('Inactive Users')
            ->assertSee($inactiveUser->name)
            ->assertSeeInOrder([$inactiveUser->name, $inactiveUser->email, 'Inactive'])
            ->assertSee('Reactivate')
            ->assertDontSee($activeUser->name);
    }

    public function test_user_management_uses_compact_bootstrap_pagination_controls(): void
    {
        $this->actingAsAdmin();
        User::factory()->count(11)->create();

        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('class="pagination"', false)
            ->assertSee('class="page-item', false)
            ->assertDontSee('<svg', false)
            ->assertSee('page=2', false);
    }

    public function test_user_management_search_matches_user_name_or_email(): void
    {
        $this->actingAsAdmin();
        User::factory()->create([
            'name' => 'Robin Searchable',
            'email' => 'robin@example.com',
        ]);
        User::factory()->create([
            'name' => 'Different Person',
            'email' => 'searchable@example.com',
        ]);
        User::factory()->create([
            'name' => 'Unrelated Person',
            'email' => 'unrelated@example.com',
        ]);

        $this->get(route('users.index', ['search' => 'searchable']))
            ->assertOk()
            ->assertSee('Robin Searchable')
            ->assertSee('Different Person')
            ->assertDontSee('Unrelated Person');
    }

    public function test_user_management_search_matches_middle_and_last_names(): void
    {
        $this->actingAsAdmin();
        User::factory()->create([
            'name' => 'Jamie',
            'middlename' => 'Taylor',
            'lastname' => 'Searchable',
        ]);

        $this->get(route('users.index', ['search' => 'Searchable']))
            ->assertOk()
            ->assertSee('Jamie Taylor Searchable');
    }

    public function test_inactive_users_table_filters_by_role_and_keeps_filters_in_pagination(): void
    {
        $this->actingAsAdmin();
        User::factory()->count(11)->create([
            'role' => 'Student',
            'status' => User::STATUS_INACTIVE,
        ]);
        User::factory()->create([
            'name' => 'Active Admin Match',
            'role' => 'Admin',
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->get(route('users.index', [
            'role' => 'Student',
            'status' => User::STATUS_INACTIVE,
        ]))
            ->assertOk()
            ->assertSee('Inactive')
            ->assertDontSee('Active Admin Match')
            ->assertSee('role=Student&amp;status=0&amp;page=2', false);
    }

    public function test_valid_user_submission_creates_a_user(): void
    {
        $this->actingAsAdmin();

        $this->post(route('users.store'), [
            'name' => 'New Account',
            'email' => 'new.account@example.com',
            'role' => 'Admin',
            'status' => User::STATUS_ACTIVE,
            'password' => 'StrongPassword123',
            'password_confirmation' => 'StrongPassword123',
        ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success', 'User account created successfully.');

        $this->assertDatabaseHas('users', [
            'name' => 'New Account',
            'email' => 'new.account@example.com',
            'role' => 'Admin',
            'status' => User::STATUS_ACTIVE,
        ]);
        $this->assertNotSame(
            'StrongPassword123',
            User::where('email', 'new.account@example.com')->value('password'),
        );
    }

    public function test_student_submission_creates_a_linked_profile_and_department_relationship(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();

        $this->post(route('users.store'), [
            'name' => 'Student Account',
            'email' => 'student.account@example.com',
            'role' => 'Student',
            'status' => User::STATUS_ACTIVE,
            'password' => 'StrongPassword123',
            'password_confirmation' => 'StrongPassword123',
            'lastname' => 'Account',
            'middlename' => 'Middle',
            'department_id' => $department->id,
        ])->assertRedirect(route('users.index'));

        $user = User::where('email', 'student.account@example.com')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'lastname' => 'Account',
            'middlename' => 'Middle',
        ]);
        $this->assertDatabaseHas('student_employees', [
            'user_id' => $user->id,
            'department_id' => $department->id,
            'employee_id' => null,
        ]);
    }

    public function test_add_user_form_hides_employee_id_but_edit_form_keeps_it(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();
        $employee = User::factory()->create(['role' => 'Employee']);
        $employee->studentEmployee()->create([
            'employee_id' => 'EMP-1001',
            'department_id' => $department->id,
        ]);

        $this->get(route('users.index'))
            ->assertOk()
            ->assertDontSee('id="createEmployeeId"', false)
            ->assertSee('id="editEmployeeId-'.$employee->id.'"', false);
    }

    public function test_employee_submission_generates_an_employee_id_automatically(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();

        $this->post(route('users.store'), [
            'name' => 'Employee Account',
            'email' => 'employee.account@example.com',
            'role' => 'Employee',
            'status' => User::STATUS_ACTIVE,
            'password' => 'StrongPassword123',
            'password_confirmation' => 'StrongPassword123',
            'lastname' => 'Account',
            'employee_id' => 'CUSTOM-123',
            'department_id' => $department->id,
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('student_employees', [
            'employee_id' => 'EMP-1001',
            'department_id' => $department->id,
        ]);
        $this->assertDatabaseMissing('student_employees', ['employee_id' => 'CUSTOM-123']);
    }

    public function test_employee_submission_uses_the_next_available_employee_id(): void
    {
        $this->actingAsAdmin();
        $department = Department::factory()->create();
        $existingEmployee = User::factory()->create(['role' => 'Employee']);
        $existingEmployee->studentEmployee()->create([
            'employee_id' => 'EMP-1003',
            'department_id' => $department->id,
        ]);

        $this->post(route('users.store'), [
            'name' => 'Next Employee',
            'email' => 'next.employee@example.com',
            'role' => 'Employee',
            'status' => User::STATUS_ACTIVE,
            'password' => 'StrongPassword123',
            'password_confirmation' => 'StrongPassword123',
            'lastname' => 'Employee',
            'department_id' => $department->id,
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('student_employees', [
            'employee_id' => 'EMP-1004',
            'department_id' => $department->id,
        ]);
    }

    public function test_user_submission_rejects_unknown_role_and_status_values(): void
    {
        $this->actingAsAdmin();

        $this->from(route('users.index'))
            ->post(route('users.store'), [
                'name' => 'Invalid Account',
                'email' => 'invalid.account@example.com',
                'role' => 'Owner',
                'status' => 'Paused',
                'password' => 'StrongPassword123',
                'password_confirmation' => 'StrongPassword123',
                '_form' => 'create',
            ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHasErrors(['role', 'status']);

        $this->assertDatabaseMissing('users', [
            'email' => 'invalid.account@example.com',
        ]);
    }

    public function test_user_update_can_reactivate_an_account(): void
    {
        $this->actingAsAdmin();

        $user = User::factory()->create([
            'role' => 'Student',
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->put(route('users.update', $user), [
            'name' => 'Reactivated Account',
            'email' => $user->email,
            'role' => 'Admin',
            'status' => User::STATUS_ACTIVE,
        ])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success', 'User account updated successfully.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Reactivated Account',
            'role' => 'Admin',
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    public function test_delete_deactivates_the_account_without_removing_it(): void
    {
        $this->actingAsAdmin();

        $user = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index', ['status' => User::STATUS_INACTIVE]))
            ->assertSessionHas('success', 'User account deactivated successfully.');

        $this->assertModelExists($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => User::STATUS_INACTIVE,
        ]);
    }

    public function test_admin_can_reactivate_an_inactive_user(): void
    {
        $this->actingAsAdmin();

        $user = User::factory()->create([
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->patch(route('users.activate', $user))
            ->assertRedirect(route('users.index', ['status' => User::STATUS_ACTIVE]))
            ->assertSessionHas('success', 'User account reactivated successfully.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    public function test_inactive_users_cannot_log_in(): void
    {
        $user = User::factory()->create([
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->from(route('login'))
            ->post(route('process_login'), [
                'email' => $user->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('danger', 'Invalid email address or password.');
    }

    public function test_active_users_can_log_in(): void
    {
        $user = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->post(route('process_login'), [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_form_submits_the_remember_me_choice(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('type="checkbox" id="remember" name="remember" value="1"', false);
    }

    public function test_login_form_displays_validation_errors_and_preserves_the_email(): void
    {
        $this->from(route('login'))
            ->followingRedirects()
            ->post(route('process_login'), [
                'email' => 'not-an-email',
                'password' => 'x',
            ])
            ->assertOk()
            ->assertSee('Please review the following:')
            ->assertSee('not-an-email')
            ->assertSee('invalid-feedback', false);
    }

    public function test_login_attempts_are_limited_per_email_and_ip(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->from(route('login'))
                ->post(route('process_login'), [
                    'email' => 'limited@example.com',
                    'password' => 'incorrect-password',
                ])->assertRedirect(route('login'));
        }

        $this->from(route('login'))
            ->post(route('process_login'), [
                'email' => 'another@example.com',
                'password' => 'incorrect-password',
            ])->assertRedirect(route('login'));

        $this->from(route('login'))
            ->post(route('process_login'), [
                'email' => 'limited@example.com',
                'password' => 'incorrect-password',
            ])->assertTooManyRequests();
    }

    public function test_remembered_logins_store_a_remember_token(): void
    {
        $user = User::factory()->create([
            'remember_token' => null,
        ]);

        $this->post(route('process_login'), [
            'email' => $user->email,
            'password' => 'password',
            'remember' => '1',
        ])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->refresh()->getRememberToken());
    }

    public function test_user_management_redirects_guests_to_login(): void
    {
        $this->get(route('users.index'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_deactivated_authenticated_users_are_logged_out_of_protected_routes(): void
    {
        $user = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
        ]);
        $this->actingAs($user);
        $user->update(['status' => User::STATUS_INACTIVE]);

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('danger', 'Your account is inactive. Please contact an administrator.');

        $this->assertGuest();
    }

    public function test_non_admin_users_cannot_manage_user_accounts(): void
    {
        $user = User::factory()->create([
            'role' => 'Student',
        ]);
        $inactiveUser = User::factory()->create([
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->patch(route('users.activate', $inactiveUser))
            ->assertForbidden();
    }

    public function test_inactive_admins_cannot_manage_user_accounts(): void
    {
        $admin = User::factory()->create([
            'role' => 'Admin',
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create([
            'role' => 'Admin',
        ]);

        $this->actingAs($admin);

        return $admin;
    }
}
