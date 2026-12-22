<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProfileManagementTest extends TestCase
{
    public function test_profile_displays_the_authenticated_users_database_information(): void
    {
        $user = User::factory()->create([
            'name' => 'Mina Student',
            'email' => 'mina.student@example.com',
            'campus_id' => 'CS-2026-3412',
            'department' => 'Computer Science',
            'phone' => '+92 300 5553412',
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('value="Mina Student"', false)
            ->assertSee('value="mina.student@example.com"', false)
            ->assertSee('value="CS-2026-3412"', false)
            ->assertSee('value="Computer Science"', false)
            ->assertSee('value="+92 300 5553412"', false)
            ->assertDontSee('Saman Fatima');
    }

    public function test_profile_update_changes_only_the_authenticated_users_profile(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'campus_id' => 'CS-2026-3413',
        ]);
        $anotherUser = User::factory()->create([
            'name' => 'Unchanged Account',
            'email' => 'unchanged@example.com',
            'campus_id' => 'CS-2026-3414',
        ]);

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Updated Student',
            'campus_id' => 'CS-2026-3415',
            'department' => 'Mathematics',
            'email' => ' UPDATED.STUDENT@example.com ',
            'phone' => '+92 300 5553415',
            'user_id' => $anotherUser->id,
        ]);

        $response->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', 'verification-link-sent');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Student',
            'campus_id' => 'CS-2026-3415',
            'department' => 'Mathematics',
            'email' => 'updated.student@example.com',
            'phone' => '+92 300 5553415',
            'role' => User::ROLE_STUDENT,
            'email_verified_at' => null,
            'email_verification_required' => true,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $anotherUser->id,
            'name' => 'Unchanged Account',
            'email' => 'unchanged@example.com',
            'campus_id' => 'CS-2026-3414',
        ]);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_profile_update_with_unchanged_email_preserves_verification(): void
    {
        Notification::fake();
        $verifiedAt = now()->subDay()->startOfSecond();
        $user = User::factory()->create([
            'email_verified_at' => $verifiedAt,
            'email_verification_required' => false,
        ]);

        $this->actingAs($user)
            ->put('/profile', $this->profileData($user))
            ->assertRedirect(route('student.profile'))
            ->assertSessionHas('success', 'Profile details updated successfully.');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertEquals($verifiedAt, $user->fresh()->email_verified_at);
        $this->assertFalse($user->fresh()->email_verification_required);
        Notification::assertNothingSent();
    }

    public function test_profile_update_validates_unique_email_and_campus_id(): void
    {
        $user = User::factory()->create([
            'campus_id' => 'CS-2026-3420',
        ]);
        $anotherUser = User::factory()->create([
            'email' => 'existing@example.com',
            'campus_id' => 'CS-2026-3421',
        ]);

        $this->actingAs($user)
            ->from('/profile')
            ->put('/profile', [
                'name' => 'Updated Student',
                'campus_id' => $anotherUser->campus_id,
                'department' => 'Computer Science',
                'email' => $anotherUser->email,
                'phone' => null,
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasErrors(['campus_id', 'email']);

        $this->assertSame('CS-2026-3420', $user->fresh()->campus_id);
    }

    public function test_profile_update_rejects_privileged_role_fields(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($user)
            ->from('/profile')
            ->put('/profile', array_merge($this->profileData($user), [
                'role' => User::ROLE_ADMIN,
            ]))
            ->assertRedirect('/profile')
            ->assertSessionHasErrors('role');

        $this->assertSame(User::ROLE_STUDENT, $user->fresh()->role);
    }

    public function test_password_update_verifies_current_password_and_stores_a_hash(): void
    {
        $user = User::factory()->create(['password' => 'CurrentPass123']);

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'CurrentPass123',
            'password' => 'UpdatedPass456',
            'password_confirmation' => 'UpdatedPass456',
        ]);

        $response->assertRedirect(route('student.profile'))
            ->assertSessionHas('success', 'Password updated successfully.');
        $this->assertTrue(Hash::check('UpdatedPass456', $user->fresh()->password));
    }

    public function test_password_update_rejects_an_incorrect_current_password(): void
    {
        $user = User::factory()->create(['password' => 'CurrentPass123']);

        $this->actingAs($user)
            ->from('/profile')
            ->put('/profile/password', [
                'current_password' => 'WrongCurrentPass',
                'password' => 'UpdatedPass456',
                'password_confirmation' => 'UpdatedPass456',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('CurrentPass123', $user->fresh()->password));
    }

    public function test_password_update_validates_confirmation(): void
    {
        $user = User::factory()->create(['password' => 'CurrentPass123']);

        $this->actingAs($user)
            ->from('/profile')
            ->put('/profile/password', [
                'current_password' => 'CurrentPass123',
                'password' => 'UpdatedPass456',
                'password_confirmation' => 'DifferentPass789',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('CurrentPass123', $user->fresh()->password));
    }

    public function test_guests_cannot_update_profiles_or_passwords(): void
    {
        $this->put('/profile', $this->profileData())
            ->assertRedirect('/login');

        $this->put('/profile/password', [
            'current_password' => 'CurrentPass123',
            'password' => 'UpdatedPass456',
            'password_confirmation' => 'UpdatedPass456',
        ])->assertRedirect('/login');
    }

    private function profileData(?User $user = null): array
    {
        return [
            'name' => $user?->name ?? 'Updated Student',
            'campus_id' => $user?->campus_id ?? 'CS-2026-3499',
            'department' => 'Computer Science',
            'email' => $user?->email ?? 'updated.student@example.com',
            'phone' => '+92 300 5553499',
        ];
    }
}
