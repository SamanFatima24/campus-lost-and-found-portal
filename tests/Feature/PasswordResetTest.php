<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    private const GENERIC_REQUEST_STATUS = 'If an account exists for this email address, we will send a password reset link.';

    public function test_forgot_password_sends_a_reset_notification_without_revealing_account_existence(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'reset.user@example.com']);

        $registeredResponse = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email]);

        $registeredResponse->assertRedirect(route('password.request'))
            ->assertSessionHas('status', self::GENERIC_REQUEST_STATUS);
        Notification::assertSentTo($user, ResetPassword::class);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);

        Notification::fake();
        $unknownResponse = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'not-registered@example.com']);

        $unknownResponse->assertRedirect(route('password.request'))
            ->assertSessionHas('status', self::GENERIC_REQUEST_STATUS);
        Notification::assertNothingSent();
    }

    public function test_reset_link_opens_the_existing_reset_form_with_token_and_email(): void
    {
        $user = User::factory()->create(['email' => 'reset.form@example.com']);
        $token = Password::broker()->createToken($user);

        $response = $this->get(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]));

        $response->assertOk()
            ->assertSee('Choose a new password')
            ->assertSee('name="token" value="'.$token.'"', false)
            ->assertSee('value="'.$user->email.'"', false)
            ->assertSee(route('password.update'), false);
    }

    public function test_successful_password_reset_consumes_token_preserves_account_access_rules_and_allows_login(): void
    {
        $user = User::factory()->create([
            'email' => 'reset.admin@example.com',
            'password' => 'OldPassword123',
            'email_verified_at' => null,
        ]);
        $user->forceFill([
            'role' => User::ROLE_ADMIN,
            'email_verification_required' => true,
        ])->save();
        $token = Password::broker()->createToken($user);

        $this->from(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $user->email,
                'password' => 'NewPassword456',
                'password_confirmation' => 'NewPassword456',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Your password has been reset. You can now sign in.');

        $this->assertTrue(Hash::check('NewPassword456', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
        $this->assertSame(User::ROLE_ADMIN, $user->fresh()->role);
        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertTrue($user->fresh()->email_verification_required);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'NewPassword456',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertRedirect(route('verification.notice'));
    }

    public function test_invalid_and_expired_tokens_cannot_reset_passwords(): void
    {
        $user = User::factory()->create([
            'email' => 'reset.invalid@example.com',
            'password' => 'OldPassword123',
        ]);
        $invalidToken = 'invalid-reset-token';

        $this->from(route('password.reset', ['token' => $invalidToken, 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => $invalidToken,
                'email' => $user->email,
                'password' => 'NewPassword456',
                'password_confirmation' => 'NewPassword456',
            ])
            ->assertRedirect(route('password.reset', ['token' => $invalidToken, 'email' => $user->email]))
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('OldPassword123', $user->fresh()->password));

        $expiredToken = Password::broker()->createToken($user);
        DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->update(['created_at' => now()->subMinutes(config('auth.passwords.users.expire') + 1)]);

        $this->from(route('password.reset', ['token' => $expiredToken, 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => $expiredToken,
                'email' => $user->email,
                'password' => 'NewPassword456',
                'password_confirmation' => 'NewPassword456',
            ])
            ->assertRedirect(route('password.reset', ['token' => $expiredToken, 'email' => $user->email]))
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('OldPassword123', $user->fresh()->password));
    }

    public function test_password_confirmation_is_required_before_resetting(): void
    {
        $user = User::factory()->create([
            'email' => 'reset.confirm@example.com',
            'password' => 'OldPassword123',
        ]);
        $token = Password::broker()->createToken($user);

        $this->from(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->post(route('password.update'), [
                'token' => $token,
                'email' => $user->email,
                'password' => 'NewPassword456',
                'password_confirmation' => 'DifferentPassword789',
            ])
            ->assertRedirect(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('OldPassword123', $user->fresh()->password));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_password_reset_request_is_broker_throttled_without_changing_the_response(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'reset.throttle@example.com']);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status', self::GENERIC_REQUEST_STATUS);

        $createdAt = DB::table('password_reset_tokens')->where('email', $user->email)->value('created_at');

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status', self::GENERIC_REQUEST_STATUS);

        $this->assertSame(
            $createdAt,
            DB::table('password_reset_tokens')->where('email', $user->email)->value('created_at')
        );
        $this->assertCount(1, Notification::sent($user, ResetPassword::class));
    }

    public function test_forgot_password_route_is_rate_limited_by_ip(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->from(route('password.request'))
                ->post(route('password.email'), ['email' => 'unknown@example.com'])
                ->assertRedirect(route('password.request'));
        }

        $this->post(route('password.email'), ['email' => 'unknown@example.com'])
            ->assertTooManyRequests();
    }

    public function test_reset_submission_route_is_rate_limited_by_ip(): void
    {
        $email = 'reset.route-throttle@example.com';
        $token = 'invalid-reset-token';
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $email]);
        $payload = [
            'token' => $token,
            'email' => $email,
            'password' => 'NewPassword456',
            'password_confirmation' => 'NewPassword456',
        ];

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->from($resetUrl)
                ->post(route('password.update'), $payload)
                ->assertRedirect($resetUrl);
        }

        $this->post(route('password.update'), $payload)
            ->assertTooManyRequests();
    }

    public function test_forgot_password_validates_email_format(): void
    {
        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'not-an-email'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHasErrors('email');
    }
}
