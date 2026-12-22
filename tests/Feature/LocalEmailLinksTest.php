<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LocalEmailLinkReader;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class LocalEmailLinksTest extends TestCase
{
    private array $previousEnvironment = [];

    protected function setUp(): void
    {
        $this->previousEnvironment = [
            'process' => getenv('APP_ENV'),
            'env' => $_ENV['APP_ENV'] ?? null,
            'has_env' => array_key_exists('APP_ENV', $_ENV),
            'server' => $_SERVER['APP_ENV'] ?? null,
            'has_server' => array_key_exists('APP_ENV', $_SERVER),
        ];

        putenv('APP_ENV=local');
        $_ENV['APP_ENV'] = 'local';
        $_SERVER['APP_ENV'] = 'local';

        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        if ($this->previousEnvironment['process'] === false) {
            putenv('APP_ENV');
        } else {
            putenv('APP_ENV='.$this->previousEnvironment['process']);
        }

        if ($this->previousEnvironment['has_env']) {
            $_ENV['APP_ENV'] = $this->previousEnvironment['env'];
        } else {
            unset($_ENV['APP_ENV']);
        }

        if ($this->previousEnvironment['has_server']) {
            $_SERVER['APP_ENV'] = $this->previousEnvironment['server'];
        } else {
            unset($_SERVER['APP_ENV']);
        }
    }

    public function test_admin_can_view_the_latest_verification_and_password_reset_links_only(): void
    {
        $this->assertSame('local', app()->environment());
        $this->assertTrue(Route::has('admin.local-email-links'));

        config(['mail.default' => 'log']);

        $admin = User::factory()->create(['email' => 'local.admin@example.com']);
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        $oldVerificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->subMinutes(5),
            ['id' => $admin->id, 'hash' => sha1($admin->email)]
        );
        $latestVerificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $admin->id, 'hash' => sha1($admin->email)]
        );
        $oldResetUrl = route('password.reset', [
            'token' => 'older-reset-token',
            'email' => $admin->email,
        ]);
        $latestResetUrl = route('password.reset', [
            'token' => 'latest-reset-token',
            'email' => $admin->email,
        ]);

        $logContents = implode("\n", [
            "[2026-12-22 16:00:00] local.DEBUG: From: no-reply@example.com\nSubject: Verify your email address\n{$oldVerificationUrl}",
            "[2026-12-22 16:01:00] local.DEBUG: From: no-reply@example.com\nSubject: Reset your password\n{$oldResetUrl}",
            "[2026-12-22 16:02:00] local.DEBUG: From: no-reply@example.com\nSubject: Verify your email address\n{$latestVerificationUrl}",
            "[2026-12-22 16:03:00] local.DEBUG: From: no-reply@example.com\nSubject: Reset your password\n{$latestResetUrl}",
            "[2026-12-22 16:04:00] local.ERROR: MAIL_LOG_SECRET and unrelated private log content",
        ]);

        $path = tempnam(sys_get_temp_dir(), 'campustrace-mail-log-');
        file_put_contents($path, $logContents);

        try {
            app()->instance(LocalEmailLinkReader::class, new LocalEmailLinkReader($path));

            $response = $this->actingAs($admin)->get(route('admin.local-email-links'));

            $response->assertOk()
                ->assertSee('Email Verification Link')
                ->assertSee('Password Reset Link')
                ->assertSee(e($latestVerificationUrl), false)
                ->assertSee(e($latestResetUrl), false)
                ->assertSee('data-copy-text="'.e($latestVerificationUrl).'"', false)
                ->assertSee('data-copy-text="'.e($latestResetUrl).'"', false)
                ->assertDontSee(e($oldVerificationUrl), false)
                ->assertDontSee(e($oldResetUrl), false)
                ->assertDontSee('MAIL_LOG_SECRET')
                ->assertDontSee('From: no-reply@example.com');
        } finally {
            unlink($path);
        }
    }

    public function test_guests_students_and_staff_cannot_access_local_email_links(): void
    {
        $url = route('admin.local-email-links');
        $this->get($url)->assertRedirect('/login');

        foreach ([User::ROLE_STUDENT, User::ROLE_STAFF] as $role) {
            $user = User::factory()->create();
            $user->forceFill(['role' => $role])->save();

            $this->actingAs($user)->get($url)->assertForbidden();
        }
    }

    public function test_page_returns_not_found_when_environment_is_not_local(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();
        $this->app['env'] = 'production';

        $this->actingAs($admin)
            ->get('/admin/local-email-links')
            ->assertNotFound();
    }

    public function test_missing_log_and_non_log_mailer_are_reported_without_exposing_log_contents(): void
    {
        config(['mail.default' => 'log']);
        $missingLog = new LocalEmailLinkReader(storage_path('framework/testing/missing-local-mail.log'));
        $result = $missingLog->latest();

        $this->assertNull($result['verificationLink']);
        $this->assertNull($result['passwordResetLink']);
        $this->assertStringContainsString('log is missing', $result['statusMessage']);

        config(['mail.default' => 'array']);
        $nonLogMailer = new LocalEmailLinkReader(storage_path('framework/testing/unused-local-mail.log'));
        $result = $nonLogMailer->latest();

        $this->assertStringContainsString('MAIL_MAILER=log', $result['statusMessage']);
    }
}
