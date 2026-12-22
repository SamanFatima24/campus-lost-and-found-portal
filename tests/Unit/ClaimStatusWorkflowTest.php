<?php

namespace Tests\Unit;

use App\Services\ClaimStatusWorkflow;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ClaimStatusWorkflowTest extends TestCase
{
    public function test_pending_claim_can_enter_review_or_reach_a_final_status(): void
    {
        $workflow = new ClaimStatusWorkflow();

        $this->assertTrue($workflow->canTransition('pending', 'under_review'));
        $this->assertTrue($workflow->canTransition('pending', 'approved'));
        $this->assertTrue($workflow->canTransition('pending', 'rejected'));
    }

    public function test_under_review_claim_can_be_requested_back_to_pending(): void
    {
        $workflow = new ClaimStatusWorkflow();

        $this->assertTrue($workflow->canTransition('under_review', 'pending'));
        $this->assertTrue($workflow->canTransition('under_review', 'approved'));
        $this->assertTrue($workflow->canTransition('under_review', 'rejected'));
    }

    public function test_final_claim_statuses_cannot_change(): void
    {
        $workflow = new ClaimStatusWorkflow();

        $this->assertFalse($workflow->canTransition('approved', 'rejected'));
        $this->assertFalse($workflow->canTransition('rejected', 'approved'));
    }

    public function test_unknown_status_is_rejected(): void
    {
        $workflow = new ClaimStatusWorkflow();

        $this->expectException(InvalidArgumentException::class);
        $workflow->transition('pending', 'cancelled');
    }
}
