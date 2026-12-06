<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_profile_routes(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('profile.update'), [])
            ->assertRedirect(route('login'));
    }

    public function test_each_user_role_can_view_their_own_profile(): void
    {
        foreach (User::ROLES as $role) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSee('My Profile')
                ->assertSee('href="'.route('profile.edit').'"', false)
                ->assertSee('name="email"', false);
        }
    }

    public function test_user_can_update_their_profile_and_password_without_changing_protected_fields(): void
    {
        $user = User::factory()->create([
            'role' => 'Student',
            'status' => User::STATUS_ACTIVE,
        ]);
        $originalPassword = $user->password;

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Updated Name',
                'lastname' => 'Updated Lastname',
                'middlename' => 'Updated Middle',
                'email' => 'updated@example.com',
                'password' => 'NewStrongPassword123',
                'password_confirmation' => 'NewStrongPassword123',
                'role' => 'Admin',
                'status' => User::STATUS_INACTIVE,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Your profile has been updated.');

        $user->refresh();

        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('Updated Lastname', $user->lastname);
        $this->assertSame('Updated Middle', $user->middlename);
        $this->assertSame('updated@example.com', $user->email);
        $this->assertSame('Student', $user->role);
        $this->assertSame(User::STATUS_ACTIVE, $user->status);
        $this->assertNotSame($originalPassword, $user->password);
        $this->assertTrue(Hash::check('NewStrongPassword123', $user->password));
    }

    public function test_user_can_keep_their_password_unchanged_when_password_fields_are_empty(): void
    {
        $user = User::factory()->create();
        $originalPassword = $user->password;

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'lastname' => $user->lastname,
                'middlename' => $user->middlename,
                'email' => $user->email,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame($originalPassword, $user->refresh()->password);
    }

    public function test_user_cannot_change_their_password_without_confirmation(): void
    {
        $user = User::factory()->create();
        $originalPassword = $user->password;

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => $user->name,
                'lastname' => $user->lastname,
                'middlename' => $user->middlename,
                'email' => $user->email,
                'password' => 'NewStrongPassword123',
                'password_confirmation' => 'DifferentPassword123',
            ])
            ->assertSessionHasErrors('password');

        $this->assertSame($originalPassword, $user->refresh()->password);
    }

    public function test_user_cannot_change_their_email_to_another_users_email(): void
    {
        $user = User::factory()->create(['email' => 'owner@example.com']);
        $originalName = $user->name;
        User::factory()->create(['email' => 'already-used@example.com']);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => 'Changed Name',
                'email' => 'already-used@example.com',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('email');

        $this->assertSame('owner@example.com', $user->refresh()->email);
        $this->assertSame($originalName, $user->name);
    }
}
