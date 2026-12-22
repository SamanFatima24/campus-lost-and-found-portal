<?php

namespace Tests\Unit;

use App\Http\Requests\StoreClaimRequest;
use PHPUnit\Framework\TestCase;

class StoreClaimRequestTest extends TestCase
{
    public function test_claim_validation_contains_security_and_file_limits(): void
    {
        $rules = (new StoreClaimRequest())->rules();

        $this->assertArrayHasKey('verification_answer', $rules);
        $this->assertContains('required', $rules['verification_answer']);
        $this->assertContains('max:1000', $rules['verification_answer']);

        $this->assertArrayHasKey('campus_id', $rules);
        $this->assertContains('required', $rules['campus_id']);
        $this->assertContains('max:50', $rules['campus_id']);
        $this->assertContains('accepted', $rules['declaration_accepted']);

        $this->assertContains('mimes:jpg,jpeg,png,webp', $rules['proof_image']);
        $this->assertContains('max:5120', $rules['proof_image']);
    }
}
