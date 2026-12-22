<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    public function test_admin_dashboard_uses_database_statistics_and_recent_public_records(): void
    {
        $admin = $this->createAdmin();
        $reporter = User::factory()->create([
            'name' => 'Private Reporter Name',
            'email' => 'private.reporter@example.com',
            'campus_id' => 'CS-2026-7660',
        ]);
        $claimant = User::factory()->create([
            'name' => 'Private Claimant Name',
            'email' => 'private.claimant@example.com',
            'campus_id' => 'CS-2026-7661',
        ]);
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);
        $books = Category::create([
            'name' => 'Books',
            'slug' => 'books',
        ]);
        $foundItem = $this->createItem($reporter, $electronics, [
            'reference' => 'ITM-ADMIN-FOUND',
            'type' => 'found',
            'status' => 'returned',
            'title' => 'Returned Found Device',
            'reported_date' => now()->subDays(2)->toDateString(),
        ]);
        $lostItem = $this->createItem($reporter, $books, [
            'reference' => 'ITM-ADMIN-LOST',
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Recent Lost Textbook',
            'reported_date' => now()->toDateString(),
        ]);

        $pendingClaim = $this->createClaim($claimant, $foundItem, [
            'claim_ref' => 'CLM-ADMIN-PENDING',
            'status' => 'pending',
        ]);
        $underReviewClaim = $this->createClaim($claimant, $lostItem, [
            'claim_ref' => 'CLM-ADMIN-REVIEW',
            'status' => 'under_review',
        ]);
        $this->createClaim($claimant, $lostItem, [
            'claim_ref' => 'CLM-ADMIN-APPROVED',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('Pending Claims')
            ->assertSee('Found Reports')
            ->assertSee('Lost Reports')
            ->assertSee('Registered Users')
            ->assertSee('Priority Verification Queue')
            ->assertSee('Recent Reports')
            ->assertSee('ITM-ADMIN-FOUND')
            ->assertSee('ITM-ADMIN-LOST')
            ->assertSee('CLM-ADMIN-PENDING')
            ->assertSee('CLM-ADMIN-REVIEW')
            ->assertDontSee('CLM-ADMIN-APPROVED')
            ->assertDontSee('Private Reporter Name')
            ->assertDontSee('Private Claimant Name')
            ->assertDontSee('private.claimant@example.com')
            ->assertDontSee('CS-2026-7661')
            ->assertDontSee('private/proof-file.pdf')
            ->assertDontSee('Sensitive proof notes')
            ->assertDontSee('Sensitive verification answer');

        $response->assertViewHas('stats', fn (array $stats) => $stats === [
            'pending_claims' => 1,
            'found_reports' => 1,
            'lost_reports' => 1,
            'registered_users' => 3,
        ]);
        $response->assertViewHas('recentItems', function ($items) {
            return $items->count() === 2
                && $items->first()['title'] === 'Recent Lost Textbook'
                && $items->last()['title'] === 'Returned Found Device';
        });
        $response->assertViewHas('recentClaims', function ($claims) use ($underReviewClaim, $pendingClaim) {
            return $claims->count() === 2
                && $claims->first()['id'] === $underReviewClaim->id
                && $claims->last()['id'] === $pendingClaim->id;
        });
        $response->assertViewHas('categoryBreakdown', function ($categories) {
            $counts = $categories->keyBy('name');

            return $counts['Electronics']['count'] === 1
                && $counts['Books']['count'] === 1;
        });
    }

    public function test_admin_dashboard_displays_empty_states_when_there_are_no_reports_claims_or_categories(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertSee('No pending claims need review.')
            ->assertSee('No categories have been created yet.')
            ->assertSee('No lost or found reports have been submitted.');
        $response->assertViewHas('stats', fn (array $stats) => $stats === [
            'pending_claims' => 0,
            'found_reports' => 0,
            'lost_reports' => 0,
            'registered_users' => 1,
        ]);
        $response->assertViewHas('recentItems', fn ($items) => $items->isEmpty());
        $response->assertViewHas('recentClaims', fn ($claims) => $claims->isEmpty());
        $response->assertViewHas('categoryBreakdown', fn ($categories) => $categories->isEmpty());
    }

    public function test_students_are_forbidden_from_the_admin_dashboard(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($student)
            ->get('/admin')
            ->assertForbidden();
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        return $admin;
    }

    private function createItem(User $reporter, Category $category, array $attributes): Item
    {
        return Item::create(array_merge([
            'user_id' => $reporter->id,
            'category_id' => $category->id,
            'reference' => 'ITM-ADMIN-DEFAULT',
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Admin dashboard test item',
            'reported_date' => now()->toDateString(),
            'location' => 'Central Library',
            'description' => 'A public report description.',
            'verification_question' => 'Sensitive verification prompt',
            'verification_answer' => 'Sensitive verification answer',
        ], $attributes));
    }

    private function createClaim(User $claimant, Item $item, array $attributes): Claim
    {
        return Claim::create(array_merge([
            'claim_ref' => 'CLM-ADMIN-DEFAULT',
            'user_id' => $claimant->id,
            'item_id' => $item->id,
            'verification_answer' => 'Sensitive proof notes',
            'campus_id' => 'CS-2026-7661',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Sensitive proof notes',
            'proof_image_path' => 'private/proof-file.pdf',
            'status' => 'pending',
        ], $attributes));
    }
}
