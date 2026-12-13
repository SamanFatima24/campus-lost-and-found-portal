<?php

namespace Tests\Feature;

use Tests\TestCase;

class ClaimPreviewTest extends TestCase
{
    public function test_claim_form_contains_csrf_required_fields_and_private_image_acceptance(): void
    {
        $response = $this->get('/items/1/claim');

        $response->assertOk();
        $response->assertSee('name="verification_answer"', false);
        $response->assertSee('name="campus_id"', false);
        $response->assertSee('name="lost_timeframe"', false);
        $response->assertSee('name="proof_description"', false);
        $response->assertSee('name="proof_image"', false);
        $response->assertSee('name="declaration_accepted"', false);
        $response->assertSee('name="_token"', false);
        $response->assertSee('.jpg,.jpeg,.png,.webp', false);
    }

    public function test_admin_claim_views_do_not_render_expected_answers(): void
    {
        $queue = $this->get('/admin/claims');
        $details = $this->get('/admin/claims/2');

        $queue->assertOk();
        $details->assertOk();
        $details->assertDontSee('Yellow cable tie with "ZN-65W"', false);
        $details->assertDontSee('Bluetooth name:', false);
        $details->assertDontSee('Expected Secret', false);
        $details->assertSee("Claimant's Verification Answer", false);
    }

    public function test_admin_claim_queue_supports_preview_filters_and_empty_state(): void
    {
        $response = $this->get('/admin/claims?status=rejected');

        $response->assertOk();
        $response->assertSee('CLM-2026-0139');
        $response->assertSee('This queue uses frontend preview data.', false);

        $emptyResponse = $this->get('/admin/claims?status=under_review');
        $emptyResponse->assertOk();
        $emptyResponse->assertSee('No claims match your current filter.');
    }
}
