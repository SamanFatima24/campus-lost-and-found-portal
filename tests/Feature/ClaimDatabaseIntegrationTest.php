<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use App\Services\ClaimProofService;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClaimDatabaseIntegrationTest extends TestCase
{
    private function createItem(User $owner, array $overrides = []): Item
    {
        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        return Item::create(array_merge([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'reference' => 'ITM-TEST-0001',
            'type' => 'found',
            'status' => 'open',
            'title' => 'Black Laptop Sleeve',
            'reported_date' => '2026-12-12',
            'location' => 'Central Library',
            'specific_spot' => 'Desk 18',
            'description' => 'A black laptop sleeve.',
            'verification_question' => 'What sticker is inside?',
            'verification_answer' => 'A blue Linux sticker',
        ], $overrides));
    }

    private function validClaimData(array $overrides = []): array
    {
        return array_merge([
            'verification_answer' => 'A blue Linux sticker',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Dec 12 around 2 PM',
            'proof_description' => 'I purchased this sleeve and have the receipt.',
            'declaration_accepted' => '1',
        ], $overrides);
    }

    public function test_guest_cannot_submit_claim(): void
    {
        $owner = User::factory()->create();
        $item = $this->createItem($owner);

        $this->post('/backend/claims/items/'.$item->id, $this->validClaimData())
            ->assertRedirect('/login');
    }

    public function test_authenticated_user_can_submit_claim_and_relationships_are_saved(): void
    {
        Storage::fake(ClaimProofService::DISK);
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);

        $response = $this->actingAs($claimant)->post(
            '/backend/claims/items/'.$item->id,
            array_merge($this->validClaimData(), [
                'proof_image' => UploadedFile::fake()->create('receipt.jpg', 100, 'image/jpeg'),
            ])
        );

        $response->assertRedirect('/items/'.$item->id);
        $claim = Claim::where('user_id', $claimant->id)->firstOrFail();
        $this->assertSame($item->id, $claim->item_id);
        $this->assertSame('pending', $claim->status);
        $this->assertNotNull($claim->proof_image_path);
        Storage::disk(ClaimProofService::DISK)->assertExists($claim->proof_image_path);
    }

    public function test_claim_submission_is_limited_per_authenticated_user(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $otherClaimant = User::factory()->create();
        $category = Category::create([
            'name' => 'Rate Limit Electronics',
            'slug' => 'rate-limit-electronics',
        ]);
        $items = [];

        for ($index = 1; $index <= 6; $index++) {
            $items[] = Item::create([
                'user_id' => $owner->id,
                'category_id' => $category->id,
                'reference' => 'ITM-RATE-LIMIT-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'type' => 'found',
                'status' => 'open',
                'title' => 'Rate limit test item '.$index,
                'reported_date' => '2026-12-22',
                'location' => 'Central Library',
                'description' => 'An item created for rate-limit testing.',
                'verification_question' => 'What color is it?',
                'verification_answer' => 'Blue',
            ]);
        }

        for ($index = 0; $index < 5; $index++) {
            $this->actingAs($claimant)
                ->post(
                    route('backend.claims.store', $items[$index]),
                    $this->validClaimData(['campus_id' => 'CS-2026-10'.str_pad((string) $index, 2, '0', STR_PAD_LEFT)])
                )
                ->assertRedirect(route('items.show', $items[$index]));
        }

        $this->actingAs($claimant)
            ->post(route('backend.claims.store', $items[5]), $this->validClaimData())
            ->assertStatus(429)
            ->assertSeeText('too many claims');

        $this->actingAs($otherClaimant)
            ->post(route('backend.claims.store', $items[5]), $this->validClaimData())
            ->assertRedirect(route('items.show', $items[5]));

        $this->assertSame(6, Claim::count());
    }

    public function test_invalid_claim_data_and_own_item_are_rejected(): void
    {
        $owner = User::factory()->create();
        $item = $this->createItem($owner);

        $this->actingAs($owner)
            ->post('/backend/claims/items/'.$item->id, $this->validClaimData())
            ->assertForbidden();

        $claimant = User::factory()->create();
        $this->actingAs($claimant)
            ->post('/backend/claims/items/'.$item->id, [
                'verification_answer' => 'x',
            ])
            ->assertSessionHasErrors([
                'verification_answer',
                'campus_id',
                'lost_timeframe',
                'proof_description',
                'declaration_accepted',
            ]);
    }

    public function test_lost_items_cannot_be_claimed_even_by_direct_requests(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $lostItem = $this->createItem($owner, ['type' => 'lost']);

        $this->actingAs($claimant)
            ->get('/items/'.$lostItem->id.'/claim')
            ->assertStatus(422);

        $this->actingAs($claimant)
            ->post('/backend/claims/items/'.$lostItem->id, $this->validClaimData())
            ->assertStatus(422);

        $this->assertDatabaseMissing('claims', ['item_id' => $lostItem->id]);
    }

    public function test_claimed_or_returned_items_reject_new_claims(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);

        foreach (['claimed', 'returned'] as $status) {
            $item->update(['status' => $status]);

            $this->actingAs($claimant)
                ->get('/items/'.$item->id.'/claim')
                ->assertStatus(422);

            $this->actingAs($claimant)
                ->post('/backend/claims/items/'.$item->id, $this->validClaimData())
                ->assertStatus(422);
        }

        $this->assertDatabaseMissing('claims', ['item_id' => $item->id]);
    }

    public function test_duplicate_active_claim_is_prevented(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);

        Claim::create([
            'claim_ref' => 'CLM-2026-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'A blue Linux sticker',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Existing proof description.',
            'status' => 'pending',
        ]);

        $this->actingAs($claimant)
            ->post('/backend/claims/items/'.$item->id, $this->validClaimData())
            ->assertSessionHasErrors('verification_answer');
    }

    public function test_claim_duplicate_is_rechecked_after_the_item_lock(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        $duplicateInserted = false;

        DB::listen(function (QueryExecuted $query) use (&$duplicateInserted, $claimant, $item): void {
            $sql = strtolower($query->sql);

            if ($duplicateInserted || ! str_contains($sql, 'exists') || ! str_contains($sql, 'claims')) {
                return;
            }

            $duplicateInserted = true;
            Claim::create([
                'claim_ref' => 'CLM-RACE-0001',
                'user_id' => $claimant->id,
                'item_id' => $item->id,
                'verification_answer' => 'A blue Linux sticker',
                'campus_id' => 'CS-RACE-0001',
                'lost_timeframe' => 'Yesterday',
                'proof_description' => 'Existing claim inserted after the initial check.',
                'status' => 'pending',
            ]);
        });

        $this->actingAs($claimant)
            ->post('/backend/claims/items/'.$item->id, $this->validClaimData())
            ->assertSessionHasErrors('verification_answer');

        $this->assertTrue($duplicateInserted);
        $this->assertDatabaseCount('claims', 1);
    }

    public function test_claim_queue_and_detail_load_and_hide_expected_answer(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        $claim = Claim::create([
            'claim_ref' => 'CLM-2026-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'The submitted answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Receipt and serial details.',
            'status' => 'pending',
        ]);

        Gate::define('viewClaims', fn () => true);
        Gate::define('reviewClaims', fn () => true);
        Gate::define('viewClaim', fn () => true);

        $this->actingAs($claimant)
            ->get('/admin/claims')
            ->assertOk()
            ->assertSee('CLM-2026-0001');

        $this->actingAs($claimant)
            ->get('/admin/claims/'.$claim->id)
            ->assertOk()
            ->assertSee('The submitted answer')
            ->assertDontSee('A blue Linux sticker');
    }

    public function test_status_transitions_and_unauthorized_review(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        $claim = Claim::create([
            'claim_ref' => 'CLM-2026-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Receipt and serial details.',
            'status' => 'pending',
        ]);

        $this->actingAs($claimant)
            ->patch('/backend/claims/'.$claim->id.'/status', ['status' => 'under_review'])
            ->assertForbidden();

        Gate::define('reviewClaims', fn () => true);
        $this->actingAs($claimant)
            ->patch('/backend/claims/'.$claim->id.'/status', ['status' => 'under_review'])
            ->assertRedirect();
        $this->assertSame('under_review', $claim->fresh()->status);

        $this->actingAs($claimant)
            ->patch('/backend/claims/'.$claim->id.'/status', ['status' => 'pending'])
            ->assertRedirect();

        $this->actingAs($claimant)
            ->patch('/backend/claims/'.$claim->id.'/status', ['status' => 'approved'])
            ->assertSessionHasErrors('status');
        $this->assertSame('pending', $claim->fresh()->status);

        $this->actingAs($claimant)
            ->post('/backend/claims/'.$claim->id.'/decision', [
                'decision' => 'approve',
                'reviewer_note' => 'Verification checklist completed.',
                'checklist' => [
                    'verification_answer_match' => '1',
                    'physical_campus_id_verified' => '1',
                    'proof_correlated' => '1',
                ],
            ])
            ->assertRedirect();
        $this->assertSame('approved', $claim->fresh()->status);
        $this->assertSame('claimed', $item->fresh()->status);

        $anotherClaimant = User::factory()->create();
        $this->actingAs($anotherClaimant)
            ->post('/backend/claims/items/'.$item->id, $this->validClaimData())
            ->assertStatus(422);
    }

    public function test_approval_transaction_rolls_back_claim_when_item_update_fails(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        $claim = Claim::create([
            'claim_ref' => 'CLM-ROLLBACK-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Receipt and serial details.',
            'status' => 'pending',
        ]);
        Gate::define('reviewClaims', fn () => true);

        DB::statement(
            "CREATE TRIGGER fail_claimed_item_update BEFORE UPDATE ON items
             WHEN NEW.status = 'claimed'
             BEGIN SELECT RAISE(FAIL, 'item status update failed'); END"
        );

        $this->actingAs($reviewer)
            ->post('/backend/claims/'.$claim->id.'/decision', [
                'decision' => 'approve',
                'reviewer_note' => 'Verification checklist completed.',
                'checklist' => [
                    'verification_answer_match' => '1',
                    'physical_campus_id_verified' => '1',
                    'proof_correlated' => '1',
                ],
            ])
            ->assertStatus(500);

        $this->assertSame('pending', $claim->fresh()->status);
        $this->assertNull($claim->fresh()->reviewer_decision);
        $this->assertSame('open', $item->fresh()->status);
    }

    public function test_more_information_cannot_be_requested_after_a_claim_is_finalized(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        $claim = Claim::create([
            'claim_ref' => 'CLM-FINAL-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Receipt and serial details.',
            'status' => 'approved',
        ]);
        Gate::define('reviewClaims', fn () => true);

        $this->actingAs($reviewer)
            ->post('/backend/claims/'.$claim->id.'/decision', [
                'decision' => 'more_info',
                'reviewer_note' => 'Please provide additional details.',
            ])
            ->assertSessionHasErrors('decision');

        $this->assertSame('approved', $claim->fresh()->status);
        $this->assertNull($claim->fresh()->reviewer_decision);
    }

    public function test_finalized_claim_detail_hides_review_actions(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $reviewer->forceFill(['role' => User::ROLE_STAFF])->save();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        $claim = Claim::create([
            'claim_ref' => 'CLM-FINAL-VIEW-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Receipt and serial details.',
            'status' => 'approved',
        ]);

        $this->actingAs($reviewer)
            ->get('/admin/claims/'.$claim->id)
            ->assertOk()
            ->assertSee('This claim has been finalized and cannot receive another decision.')
            ->assertDontSee('id="claim-decision-form"', false)
            ->assertDontSee('reject-claim-modal');
    }

    public function test_decision_checklist_and_reviewer_notes_are_required(): void
    {
        $owner = User::factory()->create();
        $reviewer = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        $claim = Claim::create([
            'claim_ref' => 'CLM-2026-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Receipt and serial details.',
            'status' => 'pending',
        ]);

        Gate::define('reviewClaims', fn () => true);

        $this->actingAs($reviewer)
            ->post('/backend/claims/'.$claim->id.'/decision', [
                'decision' => 'approve',
                'checklist' => [],
            ])
            ->assertSessionHasErrors([
                'checklist.verification_answer_match',
                'checklist.physical_campus_id_verified',
                'checklist.proof_correlated',
            ]);

        $this->actingAs($reviewer)
            ->post('/backend/claims/'.$claim->id.'/decision', [
                'decision' => 'reject',
            ])
            ->assertSessionHasErrors('reviewer_note');

        $this->actingAs($reviewer)
            ->post('/backend/claims/'.$claim->id.'/decision', [
                'decision' => 'more_info',
            ])
            ->assertSessionHasErrors('reviewer_note');
    }

    public function test_proof_is_private_and_unauthorized_or_missing_proof_is_denied(): void
    {
        Storage::fake(ClaimProofService::DISK);
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $other = User::factory()->create();
        $item = $this->createItem($owner);

        $proofPath = (new ClaimProofService)->store(
            UploadedFile::fake()->create('receipt.jpg', 100, 'image/jpeg'),
            'claimant-'.$claimant->id
        );

        $claim = Claim::create([
            'claim_ref' => 'CLM-2026-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Receipt and serial details.',
            'proof_image_path' => $proofPath,
            'status' => 'pending',
        ]);

        $proof = basename($proofPath);
        $this->actingAs($other)
            ->get('/backend/claims/'.$claim->id.'/proof/'.$proof)
            ->assertForbidden();

        $this->actingAs($claimant)
            ->get('/backend/claims/'.$claim->id.'/proof/missing.jpg')
            ->assertNotFound();

        $this->actingAs($claimant)
            ->get('/backend/claims/'.$claim->id.'/proof/'.$proof)
            ->assertOk();
    }

    public function test_failed_persistence_cleans_uploaded_proof(): void
    {
        Storage::fake(ClaimProofService::DISK);
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);

        DB::statement('CREATE TRIGGER fail_claim_insert BEFORE INSERT ON claims BEGIN SELECT RAISE(FAIL, \'insert failed\'); END');

        $this->actingAs($claimant)
            ->post('/backend/claims/items/'.$item->id, array_merge($this->validClaimData(), [
                'proof_image' => UploadedFile::fake()->create('receipt.jpg', 100, 'image/jpeg'),
            ]))
            ->assertStatus(500);

        $files = Storage::disk(ClaimProofService::DISK)->allFiles(ClaimProofService::DIRECTORY);
        $this->assertSame([], $files);
    }
}
