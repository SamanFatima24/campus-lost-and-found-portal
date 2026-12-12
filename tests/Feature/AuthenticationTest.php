<?php

namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_is_logged_in_with_hashed_password(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Areeba Tariq',
            'campus_id' => 'CS-2026-0419',
            'department' => 'Computer Science',
            'email' => 'areeba@campus.edu',
            'phone' => '+92 300 1234567',
            'password' => 'SecurePassword123',
            'password_confirmation' => 'SecurePassword123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'name' => 'Areeba Tariq',
            'campus_id' => 'CS-2026-0419',
            'department' => 'Computer Science',
            'email' => 'areeba@campus.edu',
            'phone' => '+92 300 1234567',
        ]);

        $user = User::where('email', 'areeba@campus.edu')->firstOrFail();

        $this->assertTrue(
            Hash::check('SecurePassword123', $user->password)
        );
    }

    public function test_registration_rejects_duplicate_email_and_campus_id(): void
    {
        $this->createUser();

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Another User',
                'campus_id' => 'CS-2026-0419',
                'department' => 'Computer Science',
                'email' => 'student@campus.edu',
                'phone' => '',
                'password' => 'SecurePassword123',
                'password_confirmation' => 'SecurePassword123',
                'terms' => '1',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'campus_id']);
    }

    public function test_user_can_log_in_and_remember_me_is_accepted(): void
    {
        $user = $this->createUser();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'SecurePassword123',
            'remember' => '1',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_a_validation_error(): void
    {
        $this->createUser();

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'student@campus.edu',
                'password' => 'incorrect',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_log_out_and_session_is_invalidated(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->withSession(['private_value' => 'present'])
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionMissing('private_value');

        $this->assertGuest();
    }

    public function test_profile_shows_and_updates_the_authenticated_users_details(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->get(route('student.profile'))
            ->assertOk()
            ->assertSee('student@campus.edu');

        $this->actingAs($user)
            ->put(route('student.profile.update'), [
                'name' => 'Updated Student',
                'campus_id' => 'CS-2026-0420',
                'department' => 'Mathematics',
                'email' => 'updated@campus.edu',
                'phone' => '+92 300 5555555',
            ])
            ->assertRedirect(route('student.profile'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Student',
            'campus_id' => 'CS-2026-0420',
            'department' => 'Mathematics',
            'email' => 'updated@campus.edu',
            'phone' => '+92 300 5555555',
        ]);
    }

    public function test_user_can_change_password_after_entering_current_password(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->from(route('student.profile'))
            ->put(route('student.profile.password.update'), [
                'current_password' => 'SecurePassword123',
                'password' => 'AnotherSecurePassword123',
                'password_confirmation' => 'AnotherSecurePassword123',
            ])
            ->assertRedirect(route('student.profile'))
            ->assertSessionHasNoErrors();

        $this->assertTrue(
            Hash::check('AnotherSecurePassword123', $user->fresh()->password)
        );
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Test Student',
            'campus_id' => 'CS-2026-0419',
            'department' => 'Computer Science',
            'email' => 'student@campus.edu',
            'phone' => '+92 300 1234567',
            'password' => 'SecurePassword123',
        ]);
    }
}
