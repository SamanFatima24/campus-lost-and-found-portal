<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    public function test_admin_users_page_displays_database_accounts_and_safe_profile_fields(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN, [
            'name' => 'Portal Admin',
            'email' => 'portal.admin@example.com',
        ]);
        $student = $this->createUserWithRole(User::ROLE_STUDENT, [
            'name' => 'Leena Student',
            'email' => 'leena.student@example.com',
            'campus_id' => 'CS-2026-8841',
            'department' => 'Computer Science',
            'phone' => '+92 300 5558841',
            'email_verified_at' => null,
            'password' => 'NeverDisplayThisPass123',
        ]);
        $student->forceFill(['remember_token' => 'private-remember-token'])->save();
        $staff = $this->createUserWithRole(User::ROLE_STAFF, [
            'name' => 'Omar Staff',
            'email' => 'omar.staff@example.com',
            'campus_id' => 'STF-2026-0001',
            'department' => 'Campus Staff / Faculty',
            'phone' => '+92 300 5550001',
        ]);
        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics-users-test',
        ]);
        $item = Item::create([
            'user_id' => $student->id,
            'category_id' => $category->id,
            'reference' => 'ITM-USERS-0001',
            'type' => 'found',
            'status' => 'open',
            'title' => 'Student report count item',
            'reported_date' => now()->toDateString(),
            'location' => 'Central Library',
            'description' => 'Test report count.',
        ]);
        Claim::create([
            'claim_ref' => 'CLM-USERS-0001',
            'user_id' => $student->id,
            'item_id' => $item->id,
            'verification_answer' => 'Private answer',
            'campus_id' => 'CS-2026-8841',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Private proof.',
            'proof_image_path' => 'private/users-test-proof.pdf',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertOk()
            ->assertSee('Leena Student')
            ->assertSee('leena.student@example.com')
            ->assertSee('CS-2026-8841')
            ->assertSee('Computer Science')
            ->assertSee('+92 300 5558841')
            ->assertSee('Omar Staff')
            ->assertSee('Campus Staff / Faculty')
            ->assertSee('Staff')
            ->assertSee('Student')
            ->assertSee('Admin')
            ->assertSee('1 reports • 1 claims')
            ->assertSee('Unverified')
            ->assertSee('Verified')
            ->assertDontSee('Saman Fatima')
            ->assertDontSee('Campus Security Desk')
            ->assertDontSee('NeverDisplayThisPass123')
            ->assertDontSee($student->fresh()->password, false)
            ->assertDontSee('private-remember-token')
            ->assertDontSee('private/users-test-proof.pdf');

        $response->assertViewHas('users', function ($users) use ($student) {
            $listedStudent = $users->firstWhere('id', $student->id);

            return $users->count() === 3
                && $listedStudent !== null
                && $listedStudent->reports_count === 1
                && $listedStudent->claims_count === 1;
        });
    }

    public function test_existing_search_and_role_filters_apply_to_database_users(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $this->createUserWithRole(User::ROLE_STAFF, [
            'name' => 'Filterable Staff Member',
            'email' => 'filterable.staff@example.com',
        ]);
        $this->createUserWithRole(User::ROLE_STUDENT, [
            'name' => 'Unmatched Student',
            'email' => 'unmatched.student@example.com',
        ]);

        $response = $this->actingAs($admin)->get('/admin/users?role=Staff&q=filterable');

        $response->assertOk()
            ->assertSee('Filterable Staff Member')
            ->assertDontSee('Unmatched Student')
            ->assertDontSee('unmatched.student@example.com');
        $response->assertViewHas('users', fn ($users) => $users->count() === 1);
    }

    public function test_admin_users_page_shows_empty_state_when_filters_find_no_accounts(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);

        $response = $this->actingAs($admin)->get('/admin/users?q=no-matching-account');

        $response->assertOk()
            ->assertSee('No campus users match the current filters.');
        $response->assertViewHas('users', fn ($users) => $users->isEmpty());
    }

    public function test_only_admins_can_access_the_admin_users_page(): void
    {
        $student = $this->createUserWithRole(User::ROLE_STUDENT);
        $staff = $this->createUserWithRole(User::ROLE_STAFF);

        foreach ([$student, $staff] as $user) {
            $this->actingAs($user)
                ->get('/admin/users')
                ->assertForbidden();
        }
    }

    private function createUserWithRole(string $role, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->forceFill(['role' => $role])->save();

        return $user;
    }
}
