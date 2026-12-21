<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use App\Services\ClaimProofService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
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
            ->assertRedirect();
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

        $proofPath = (new ClaimProofService())->store(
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
