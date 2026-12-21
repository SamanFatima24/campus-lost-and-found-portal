<?php

namespace Tests\Feature;

use App\Models\User;
use App\Http\Requests\RecordClaimDecisionRequest;
use App\Services\ClaimProofService;
use App\Services\ClaimStatusWorkflow;
use App\Http\Requests\StoreClaimRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ClaimBackendPreparationTest extends TestCase
{
    public function test_backend_claim_routes_require_authentication(): void
    {
        $this->get('/backend/claims')->assertRedirect('/login');
        $this->post('/backend/claims/items/1')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_reach_creation_but_staff_capabilities_remain_denied(): void
    {
        $user = new User();
        $user->forceFill([
            'id' => 1,
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->actingAs($user);

        $this->get('/backend/claims')->assertForbidden();
        $this->post('/backend/claims/items/1')->assertNotFound();
        $this->get('/backend/claims/1')->assertNotFound();
        $this->patch('/backend/claims/1/status')->assertNotFound();
        $this->post('/backend/claims/1/decision')->assertNotFound();
    }

    public function test_staff_claim_gates_remain_fail_closed(): void
    {
        $user = User::factory()->create();

        $this->assertFalse(Gate::forUser($user)->allows('viewClaims'));
        $this->assertFalse(Gate::forUser($user)->allows('reviewClaims'));
    }

    public function test_proof_service_stores_valid_image_on_private_local_disk(): void
    {
        Storage::fake(ClaimProofService::DISK);
        Storage::fake('public');

        $service = new ClaimProofService();
        $path = $service->store(
            UploadedFile::fake()->create('receipt.jpg', 100, 'image/jpeg'),
            'claimant-1'
        );

        $this->assertStringStartsWith('claims/proof-images/claimant-1/', $path);
        Storage::disk(ClaimProofService::DISK)->assertExists($path);
        Storage::disk('public')->assertMissing($path);
        $this->assertTrue($service->exists($path));
    }

    public function test_proof_service_rejects_disallowed_file_type(): void
    {
        Storage::fake(ClaimProofService::DISK);

        $this->expectException(ValidationException::class);

        (new ClaimProofService())->validate(
            UploadedFile::fake()->create('proof.pdf', 100, 'application/pdf')
        );
    }

    public function test_proof_service_rejects_file_over_five_megabytes(): void
    {
        Storage::fake(ClaimProofService::DISK);

        $this->expectException(ValidationException::class);

        (new ClaimProofService())->validate(
            UploadedFile::fake()->create('proof.jpg', 5121, 'image/jpeg')
        );
    }

    public function test_decision_validation_requires_all_checklist_items_for_approval(): void
    {
        $request = RecordClaimDecisionRequest::create('/backend/claims/1/decision', 'POST', [
            'decision' => 'approve',
            'checklist' => [],
        ]);
        $validator = Validator::make(
            $request->all(),
            $request->rules(),
            $request->messages()
        );
        $request->withValidator($validator);

        $this->assertTrue($validator->fails());
    }

    public function test_status_request_accepts_all_prepared_claim_statuses(): void
    {
        $statuses = ClaimStatusWorkflow::statuses();

        $this->assertEquals(
            ['pending', 'under_review', 'approved', 'rejected'],
            $statuses
        );
    }

    public function test_campus_id_validation_does_not_assume_one_legacy_format(): void
    {
        $request = new StoreClaimRequest();
        $validator = Validator::make([
            'verification_answer' => 'Blue bicycle',
            'campus_id' => 'A123',
            'lost_timeframe' => 'Dec 12 around noon',
            'proof_description' => 'A complete description of my ownership proof.',
            'declaration_accepted' => '1',
        ], $request->rules(), $request->messages());

        $this->assertFalse($validator->fails());
    }
}
