<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    public function test_public_mass_assignment_cannot_set_a_privileged_role(): void
    {
        $user = User::create([
            'name' => 'New Student',
            'email' => 'new-student@example.com',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertTrue($user->isStudent());
        $this->assertFalse($user->isStaff());
        $this->assertFalse($user->isAdmin());
    }

    public function test_trusted_console_command_assigns_roles_after_confirmation(): void
    {
        $user = User::factory()->create();

        $this->artisan('users:assign-role', [
            'user' => $user->id,
            'role' => User::ROLE_ADMIN,
        ])
            ->expectsConfirmation("Assign the admin role to {$user->email}?", 'yes')
            ->expectsOutput("Assigned the admin role to {$user->email}.")
            ->assertExitCode(0);

        $this->assertTrue($user->fresh()->isAdmin());
    }

    public function test_trusted_console_command_rejects_unknown_roles(): void
    {
        $user = User::factory()->create();

        $this->artisan('users:assign-role', [
            'user' => $user->id,
            'role' => 'superadmin',
        ])
            ->expectsOutput('The role must be student, staff, or admin.')
            ->assertExitCode(2);

        $this->assertTrue($user->fresh()->isStudent());
    }

    public function test_claim_gates_allow_only_staff_and_admin(): void
    {
        $student = User::factory()->create();
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);

        $this->assertFalse(Gate::forUser($student)->allows('viewClaims'));
        $this->assertFalse(Gate::forUser($student)->allows('reviewClaims'));

        foreach ([$staff, $admin] as $user) {
            $this->assertTrue(Gate::forUser($user)->allows('viewClaims'));
            $this->assertTrue(Gate::forUser($user)->allows('reviewClaims'));
        }
    }

    public function test_students_get_forbidden_and_staff_and_admin_can_use_claim_review_routes(): void
    {
        $claimant = User::factory()->create();
        $student = User::factory()->create();
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $staffClaim = $this->createClaim($claimant);
        $adminClaim = $this->createClaim($claimant);

        $this->actingAs($student)
            ->get('/backend/claims')
            ->assertForbidden();

        $this->actingAs($student)
            ->get('/admin/claims')
            ->assertForbidden();

        $this->actingAs($student)
            ->post('/backend/claims/'.$staffClaim->id.'/decision', [
                'decision' => 'more_info',
                'reviewer_note' => 'Please provide another identifying detail.',
            ])
            ->assertForbidden();
        $this->actingAs($student)
            ->post('/backend/claims/'.$staffClaim->id.'/decision', [
                'decision' => 'approve',
                'checklist' => [
                    'verification_answer_match' => '1',
                    'physical_campus_id_verified' => '1',
                    'proof_correlated' => '1',
                ],
            ])
            ->assertForbidden();
        $this->assertSame('pending', $staffClaim->fresh()->status);
        $this->assertSame('open', $staffClaim->item->fresh()->status);

        $this->actingAs($staff)
            ->get('/backend/claims')
            ->assertOk();

        $this->actingAs($staff)
            ->get('/admin/claims')
            ->assertOk();

        $this->actingAs($staff)
            ->post('/backend/claims/'.$staffClaim->id.'/decision', [
                'decision' => 'more_info',
                'reviewer_note' => 'Please provide another identifying detail.',
            ])
            ->assertRedirect();

        $this->assertSame('under_review', $staffClaim->fresh()->status);
        $this->assertSame('more_info', $staffClaim->fresh()->reviewer_decision);

        $this->actingAs($claimant)
            ->get('/backend/claims/'.$staffClaim->id)
            ->assertOk()
            ->assertSee('Please provide another identifying detail.');
        $this->actingAs($claimant)
            ->get('/my-claims')
            ->assertOk()
            ->assertSee('Staff requested additional information.');

        $this->actingAs($admin)
            ->get('/backend/claims')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/claims')
            ->assertOk();

        $this->actingAs($admin)
            ->post('/backend/claims/'.$adminClaim->id.'/decision', [
                'decision' => 'approve',
                'checklist' => [
                    'verification_answer_match' => '1',
                    'physical_campus_id_verified' => '1',
                    'proof_correlated' => '1',
                ],
            ])
            ->assertRedirect();

        $this->assertSame('approved', $adminClaim->fresh()->status);
        $this->assertSame('claimed', $adminClaim->item->fresh()->status);
    }

    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function createClaim(User $claimant): Claim
    {
        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics-'.uniqid(),
        ]);
        $item = Item::create([
            'user_id' => $claimant->id,
            'category_id' => $category->id,
            'reference' => 'ITM-'.uniqid(),
            'type' => 'found',
            'status' => 'open',
            'title' => 'Black Laptop Sleeve',
            'reported_date' => '2026-12-12',
            'location' => 'Central Library',
            'specific_spot' => 'Desk 18',
            'description' => 'A black laptop sleeve.',
            'verification_question' => 'What sticker is inside?',
            'verification_answer' => 'A blue Linux sticker',
        ]);

        return Claim::create([
            'claim_ref' => 'CLM-'.uniqid(),
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'A blue Linux sticker',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Dec 12 around 2 PM',
            'proof_description' => 'I purchased this sleeve and have the receipt.',
            'status' => 'pending',
        ]);
    }
}
