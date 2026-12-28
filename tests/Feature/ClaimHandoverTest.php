<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ClaimHandoverTest extends TestCase
{
    public function test_approval_keeps_the_item_claimed_and_shows_collection_instructions(): void
    {
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $claimant = User::factory()->create();
        $item = $this->createItem($claimant, 'found');
        $claim = $this->createClaim($claimant, $item);

        $this->actingAs($staff)
            ->post(route('backend.claims.decision', $claim), [
                'decision' => 'approve',
                'checklist' => [
                    'verification_answer_match' => '1',
                    'physical_campus_id_verified' => '1',
                    'proof_correlated' => '1',
                ],
            ])
            ->assertRedirect();

        $this->assertSame('approved', $claim->fresh()->status);
        $this->assertSame('claimed', $item->fresh()->status);

        $this->actingAs($claimant)
            ->get(route('student.my-claims'))
            ->assertOk()
            ->assertSee('Your claim has been approved. Please contact the university Lost and Found office to collect your item. Bring your student ID for verification.');
    }

    public function test_student_cannot_complete_handover_or_bypass_it_through_item_status_routes(): void
    {
        $claimant = User::factory()->create();
        $item = $this->createItem($claimant, 'found', 'claimed');
        $claim = $this->createClaim($claimant, $item, 'approved');

        $this->actingAs($claimant)
            ->post(route('backend.claims.handover', $claim))
            ->assertForbidden();

        $this->actingAs($claimant)
            ->put(route('items.update', $item), [
                'type' => 'found',
                'status' => 'returned',
                'title' => $item->title,
                'category_id' => $item->category->slug,
                'location' => $item->location,
                'description' => $item->description,
            ])
            ->assertForbidden();

        $this->assertSame('approved', $claim->fresh()->status);
        $this->assertSame('claimed', $item->fresh()->status);
    }

    public function test_staff_can_handover_item_and_resolve_only_the_selected_claimant_lost_report(): void
    {
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $claimant = User::factory()->create();
        $otherUser = User::factory()->create();
        $foundItem = $this->createItem($otherUser, 'found', 'claimed');
        $claim = $this->createClaim($claimant, $foundItem, 'approved');
        $selectedLostReport = $this->createItem($claimant, 'lost');
        $unrelatedLostReport = $this->createItem($claimant, 'lost');
        $anotherUserLostReport = $this->createItem($otherUser, 'lost');
        $claimantFoundReport = $this->createItem($claimant, 'found');

        $this->actingAs($staff)
            ->get(route('admin.claims.show', $claim))
            ->assertOk()
            ->assertSee($selectedLostReport->reference)
            ->assertSee($unrelatedLostReport->reference);
        $this->actingAs($staff)
            ->get(route('backend.claims.show', $claim))
            ->assertOk()
            ->assertSee('Record Physical Handover');

        foreach ([$anotherUserLostReport, $claimantFoundReport] as $invalidReport) {
            $this->actingAs($staff)
                ->post(route('backend.claims.handover', $claim), [
                    'lost_report_id' => $invalidReport->id,
                ])
                ->assertSessionHasErrors('lost_report_id');

            $this->assertSame('claimed', $foundItem->fresh()->status);
        }

        $this->actingAs($staff)
            ->post(route('backend.claims.handover', $claim), [
                'lost_report_id' => $selectedLostReport->id,
            ])
            ->assertRedirect(route('admin.claims.show', $claim))
            ->assertSessionHas('success', 'Physical handover recorded successfully.');

        $this->assertSame('returned', $foundItem->fresh()->status);
        $this->assertSame('returned', $selectedLostReport->fresh()->status);
        $this->assertSame('open', $unrelatedLostReport->fresh()->status);
        $this->assertSame('open', $anotherUserLostReport->fresh()->status);
        $this->assertSame('open', $claimantFoundReport->fresh()->status);
        $this->assertSame('approved', $claim->fresh()->status);

        $this->actingAs($staff)
            ->post(route('backend.claims.handover', $claim))
            ->assertSessionHasErrors('handover');

        $this->assertSame('returned', $foundItem->fresh()->status);
        $this->assertSame('approved', $claim->fresh()->status);
    }

    public function test_handover_is_allowed_without_a_lost_report_and_direct_admin_status_change_is_blocked(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $claimant = User::factory()->create();
        $item = $this->createItem(User::factory()->create(), 'found', 'claimed');
        $claim = $this->createClaim($claimant, $item, 'approved');

        $this->actingAs($admin)
            ->patch(route('admin.items.status.update', $item), ['status' => 'returned'])
            ->assertSessionHasErrors('status');

        $this->assertSame('claimed', $item->fresh()->status);

        $this->actingAs($admin)
            ->post(route('backend.claims.handover', $claim))
            ->assertRedirect(route('admin.claims.show', $claim));

        $this->assertSame('returned', $item->fresh()->status);
        $this->assertSame('approved', $claim->fresh()->status);
    }

    public function test_handover_updates_roll_back_together_if_lost_report_update_fails(): void
    {
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $claimant = User::factory()->create();
        $item = $this->createItem(User::factory()->create(), 'found', 'claimed');
        $claim = $this->createClaim($claimant, $item, 'approved');
        $lostReport = $this->createItem($claimant, 'lost');

        DB::statement(
            "CREATE TRIGGER fail_lost_report_handover BEFORE UPDATE ON items
             WHEN OLD.type = 'lost' AND NEW.status = 'returned'
             BEGIN SELECT RAISE(FAIL, 'lost report update failed'); END"
        );

        $this->actingAs($staff)
            ->post(route('backend.claims.handover', $claim), [
                'lost_report_id' => $lostReport->id,
            ])
            ->assertStatus(500);

        $this->assertSame('claimed', $item->fresh()->status);
        $this->assertSame('open', $lostReport->fresh()->status);
        $this->assertSame('approved', $claim->fresh()->status);
    }

    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function createItem(User $owner, string $type, string $status = 'open'): Item
    {
        $category = Category::firstOrCreate(
            ['slug' => 'handover-electronics'],
            ['name' => 'Handover Electronics']
        );

        return Item::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'reference' => 'ITM-HANDOVER-'.uniqid(),
            'type' => $type,
            'status' => $status,
            'title' => ucfirst($type).' report for handover testing',
            'reported_date' => now()->toDateString(),
            'location' => 'Central Library',
            'description' => 'A handover test report.',
        ]);
    }

    private function createClaim(User $claimant, Item $item, string $status = 'pending'): Claim
    {
        return Claim::create([
            'claim_ref' => 'CLM-HANDOVER-'.uniqid(),
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'Private answer',
            'campus_id' => 'CS-HANDOVER-0001',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Ownership evidence for handover testing.',
            'status' => $status,
        ]);
    }
}
