<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    public function test_new_unverified_users_are_redirected_from_protected_features_but_can_sign_out(): void
    {
        $user = $this->createPendingUser();

        $this->actingAs($user)
            ->get('/my-items')
            ->assertRedirect(route('verification.notice'));

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee('Resend verification email');

        $this->post('/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_legacy_unverified_accounts_keep_their_existing_student_and_admin_access(): void
    {
        $student = User::factory()->unverified()->create([
            'email_verification_required' => false,
        ]);
        $admin = $this->createPendingUser(User::ROLE_ADMIN, required: false);

        $this->actingAs($student)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_role_authorization_remains_in_effect_for_pending_accounts(): void
    {
        $student = $this->createPendingUser(User::ROLE_STUDENT);
        $staff = $this->createPendingUser(User::ROLE_STAFF);
        $admin = $this->createPendingUser(User::ROLE_ADMIN);

        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->actingAs($staff)->get('/admin')->assertRedirect(route('verification.notice'));
        $this->actingAs($admin)->get('/admin')->assertRedirect(route('verification.notice'));
    }

    public function test_valid_signed_verification_link_marks_the_authenticated_users_email_verified(): void
    {
        $user = $this->createPendingUser();
        $url = $this->verificationUrl($user);

        $this->actingAs($user)
            ->get($url)
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('success', 'Your email address has been verified.');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->actingAs($user->fresh())->get('/my-items')->assertOk();
    }

    public function test_invalid_hash_and_expired_signed_links_do_not_verify_an_email(): void
    {
        $user = $this->createPendingUser();
        $parameters = [
            'id' => $user->getKey(),
            'hash' => sha1($user->getEmailForVerification()),
        ];
        $invalidHashUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->getKey(), 'hash' => sha1('someone-else@example.com')]
        );
        $expiredUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->subMinute(),
            $parameters
        );

        $this->actingAs($user)
            ->get($invalidHashUrl)
            ->assertForbidden();

        $this->get($expiredUrl)
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('error');

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_a_user_cannot_verify_another_users_email(): void
    {
        $owner = $this->createPendingUser();
        $otherUser = $this->createPendingUser();

        $this->actingAs($otherUser)
            ->get($this->verificationUrl($owner))
            ->assertForbidden();

        $this->assertFalse($owner->fresh()->hasVerifiedEmail());
    }

    public function test_unverified_users_can_resend_their_verification_email(): void
    {
        Notification::fake();
        $user = $this->createPendingUser();

        $this->actingAs($user)
            ->from(route('verification.notice'))
            ->post(route('verification.send'))
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', 'verification-link-sent');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    private function createPendingUser(string $role = User::ROLE_STUDENT, bool $required = true): User
    {
        $user = User::factory()->unverified()->create();
        $user->forceFill([
            'role' => $role,
            'email_verification_required' => $required,
        ])->save();

        return $user;
    }

    private function verificationUrl(User $user): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );
    }
}
