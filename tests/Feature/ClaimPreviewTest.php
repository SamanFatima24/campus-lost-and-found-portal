<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ClaimPreviewTest extends TestCase
{
    private function createItem(User $owner): Item
    {
        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        return Item::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'reference' => 'ITM-2026-0001',
            'type' => 'found',
            'status' => 'open',
            'title' => 'Black Laptop Sleeve',
            'reported_date' => '2026-12-12',
            'location' => 'Central Library',
            'description' => 'A black laptop sleeve.',
            'verification_question' => 'What sticker is inside?',
            'verification_answer' => 'A secret blue Linux sticker',
        ]);
    }

    public function test_claim_form_contains_csrf_required_fields_and_private_image_acceptance(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);

        $response = $this->actingAs($claimant)->get('/items/'.$item->id.'/claim');

        $response->assertOk();
        $response->assertSee('action="'.route('backend.claims.store', $item->id).'"', false);
        $response->assertSee('method="POST"', false);
        $response->assertSee('enctype="multipart/form-data"', false);
        $response->assertDontSee('data-preview-form', false);
        $response->assertDontSee('data-preview-message', false);
        $response->assertDontSee('This preview', false);
        $response->assertSee('Verification answers and proof files are private', false);
        $response->assertSee('name="verification_answer"', false);
        $response->assertSee('name="campus_id"', false);
        $response->assertSee('name="lost_timeframe"', false);
        $response->assertSee('name="proof_description"', false);
        $response->assertSee('name="proof_image"', false);
        $response->assertSee('name="declaration_accepted"', false);
        $response->assertSee('name="_token"', false);
        $response->assertSee('.jpg,.jpeg,.png,.webp', false);
    }

    public function test_claim_post_route_requires_authentication_and_create_claim_authorization(): void
    {
        $route = Route::getRoutes()->getByName('backend.claims.store');

        $this->assertNotNull($route);
        $this->assertContains('auth', $route->gatherMiddleware());
        $this->assertContains('can:createClaim', $route->gatherMiddleware());
    }

    public function test_guest_cannot_submit_claim(): void
    {
        $owner = User::factory()->create();
        $item = $this->createItem($owner);

        $this->post('/backend/claims/items/'.$item->id, [
            'verification_answer' => 'A blue Linux sticker',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'December 12 around 2 PM',
            'proof_description' => 'I have the receipt and serial details.',
            'declaration_accepted' => '1',
        ])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_submit_and_claim_is_persisted(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);

        $this->actingAs($claimant)
            ->from('/items/'.$item->id.'/claim')
            ->post('/backend/claims/items/'.$item->id, [
                'verification_answer' => 'A blue Linux sticker',
                'campus_id' => 'CS-2026-0419',
                'lost_timeframe' => 'December 12 around 2 PM',
                'proof_description' => 'I have the receipt and serial details.',
                'declaration_accepted' => '1',
            ])
            ->assertRedirect('/items/'.$item->id)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('claims', [
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'campus_id' => 'CS-2026-0419',
            'status' => 'pending',
        ]);
    }

    public function test_invalid_claim_submission_returns_to_form_with_errors_and_old_input(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);

        $this->actingAs($claimant)
            ->from('/items/'.$item->id.'/claim')
            ->post('/backend/claims/items/'.$item->id, [
                'verification_answer' => 'x',
                'campus_id' => '',
                'lost_timeframe' => 'tiny',
                'proof_description' => 'short',
                'declaration_accepted' => '0',
            ])
            ->assertRedirect('/items/'.$item->id.'/claim')
            ->assertSessionHasErrors([
                'verification_answer',
                'campus_id',
                'lost_timeframe',
                'proof_description',
                'declaration_accepted',
            ])
            ->assertSessionHas('_old_input.verification_answer', 'x');
    }

    public function test_admin_claim_views_do_not_render_expected_answers(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        $claim = Claim::create([
            'claim_ref' => 'CLM-2026-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'The claimant submitted answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'December 12',
            'proof_description' => 'Receipt details.',
            'status' => 'pending',
        ]);

        Gate::define('viewClaims', fn () => true);
        Gate::define('reviewClaims', fn () => true);
        Gate::define('viewClaim', fn () => true);

        $queue = $this->actingAs($claimant)->get('/admin/claims');
        $details = $this->actingAs($claimant)->get('/admin/claims/'.$claim->id);

        $queue->assertOk();
        $details->assertOk();
        $details->assertDontSee('A secret blue Linux sticker', false);
        $details->assertSee("Claimant's Verification Answer", false);
        $details->assertDontSee('Attachment Preview Placeholder');
    }

    public function test_admin_claim_queue_supports_database_filters_and_empty_state(): void
    {
        $owner = User::factory()->create();
        $claimant = User::factory()->create();
        $item = $this->createItem($owner);
        Claim::create([
            'claim_ref' => 'CLM-2026-0001',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'December 12',
            'proof_description' => 'Receipt details.',
            'status' => 'rejected',
        ]);

        Gate::define('viewClaims', fn () => true);
        Gate::define('reviewClaims', fn () => true);

        $response = $this->actingAs($claimant)->get('/admin/claims?status=rejected');

        $response->assertOk();
        $response->assertSee('CLM-2026-0001');

        $emptyResponse = $this->actingAs($claimant)->get('/admin/claims?status=under_review&q=does-not-exist');
        $emptyResponse->assertOk();
        $emptyResponse->assertSee('No claims match your current filter.');
    }
}
