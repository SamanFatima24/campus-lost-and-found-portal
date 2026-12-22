<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_registration_creates_a_hashed_student_by_default(): void
    {
        Notification::fake();
        $this->get('/register')->assertOk();
        $sessionId = session()->getId();

        $response = $this->post('/register', $this->validRegistration());

        $user = User::where('email', 'new.student@example.com')->firstOrFail();

        $response->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', 'verification-link-sent');
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->isStudent());
        $this->assertNull($user->email_verified_at);
        $this->assertTrue($user->email_verification_required);
        $this->assertSame('CS-2026-0201', $user->campus_id);
        $this->assertSame('Computer Science', $user->department);
        $this->assertSame('+92 300 5551234', $user->phone);
        $this->assertTrue(Hash::check('CampusPass123', $user->password));
        $this->assertNotSame($sessionId, session()->getId());
        $this->get('/my-items')->assertRedirect(route('verification.notice'));
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_registration_rejects_privileged_role_fields(): void
    {
        $response = $this->from('/register')->post('/register', array_merge(
            $this->validRegistration(),
            [
                'role' => User::ROLE_ADMIN,
                'is_admin' => true,
                'isStaff' => false,
            ]
        ));

        $response->assertRedirect('/register')
            ->assertSessionHasErrors(['role', 'is_admin', 'isStaff']);

        $this->assertDatabaseMissing('users', ['email' => 'new.student@example.com']);
        $this->assertGuest();
    }

    public function test_registration_validates_required_fields_unique_values_and_password_confirmation(): void
    {
        User::factory()->create([
            'email' => 'existing@example.com',
            'campus_id' => 'CS-2026-0202',
        ]);

        $this->from('/register')
            ->post('/register', $this->validRegistration([
                'email' => 'existing@example.com',
                'campus_id' => 'CS-2026-0202',
                'password_confirmation' => 'DifferentPass123',
                'terms' => null,
            ]))
            ->assertRedirect('/register')
            ->assertSessionHasErrors([
                'email',
                'campus_id',
                'password',
                'terms',
            ]);
    }

    public function test_login_authenticates_and_regenerates_the_session(): void
    {
        $user = User::factory()->create([
            'email' => 'login.user@example.com',
            'password' => 'CampusPass123',
        ]);

        $this->get('/login')->assertOk();
        $sessionId = session()->getId();

        $this->post('/login', [
            'email' => ' LOGIN.USER@example.com ',
            'password' => 'CampusPass123',
            'remember' => '1',
        ])
            ->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionId, session()->getId());
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'login.user@example.com',
            'password' => 'CampusPass123',
        ]);

        $this->from('/login')
            ->post('/login', [
                'email' => 'login.user@example.com',
                'password' => 'incorrect-password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_users_can_log_out_and_the_session_is_invalidated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertOk();
        $sessionId = session()->getId();

        $this->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertNotSame($sessionId, session()->getId());
    }

    public function test_authenticated_identity_is_used_in_navbar_student_dashboard_and_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Ibrahim Example',
            'email' => 'ibrahim@example.com',
            'campus_id' => 'CS-2026-0999',
            'department' => 'Computer Science',
            'phone' => '+92 300 0000999',
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Ibrahim Example')
            ->assertSee('ibrahim@example.com')
            ->assertDontSee('Saman Fatima')
            ->assertDontSee('saman.fatima@campus.edu');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Welcome back, Ibrahim Example')
            ->assertSee('CS-2026-0999')
            ->assertDontSee('Saman Fatima');

        $this->get('/profile')
            ->assertOk()
            ->assertSee('value="Ibrahim Example"', false)
            ->assertSee('value="CS-2026-0999"', false)
            ->assertSee('value="ibrahim@example.com"', false)
            ->assertSee('value="+92 300 0000999"', false)
            ->assertDontSee('Saman Fatima')
            ->assertDontSee('saman.fatima@campus.edu');
    }

    public function test_admin_layout_displays_the_authenticated_staff_name(): void
    {
        $user = User::factory()->create(['name' => 'Nadia Staff']);
        $user->forceFill(['role' => User::ROLE_STAFF])->save();

        $this->actingAs($user)
            ->get('/admin/items')
            ->assertOk()
            ->assertSee('Nadia Staff')
            ->assertDontSee('Campus Desk Admin');
    }

    public function test_guests_are_redirected_from_student_identity_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_initial_admin_can_only_be_created_with_the_trusted_console_command(): void
    {
        Notification::fake();

        $this->artisan('users:create-admin')
            ->expectsQuestion('Full name', 'Campus Admin')
            ->expectsQuestion('Campus ID', 'ADM-0001')
            ->expectsQuestion('Department (optional)', 'Campus Staff / Faculty')
            ->expectsQuestion('Email', 'admin@example.com')
            ->expectsQuestion('Phone (optional)', '')
            ->expectsQuestion('Password', 'AdminPass123')
            ->expectsQuestion('Confirm password', 'AdminPass123')
            ->expectsConfirmation('Create the initial Admin account for admin@example.com?', 'yes')
            ->expectsOutput('Created the Admin account for admin@example.com.')
            ->assertExitCode(0);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertNull($admin->email_verified_at);
        $this->assertTrue($admin->email_verification_required);
        $this->assertTrue(Hash::check('AdminPass123', $admin->password));
        Notification::assertSentTo($admin, VerifyEmail::class);
    }

    private function validRegistration(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New Student',
            'campus_id' => 'CS-2026-0201',
            'department' => 'Computer Science',
            'email' => 'new.student@example.com',
            'phone' => '+92 300 5551234',
            'password' => 'CampusPass123',
            'password_confirmation' => 'CampusPass123',
            'terms' => '1',
        ], $overrides);
    }
}
