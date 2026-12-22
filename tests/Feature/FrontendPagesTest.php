<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    protected User $testUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testUser = User::factory()->create();

        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $accessories = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
        ]);

        // Oldest item: ID 1
        Item::create([
            'user_id' => $this->testUser->id,
            'category_id' => $accessories->id,
            'reference' => 'ITM-2026-0001',
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Insulated Stainless Steel Water Bottle',
            'reported_date' => now()->subDays(30)->toDateString(),
            'location' => 'Central Library',
            'specific_spot' => 'Reading Area',
            'description' => 'A stainless steel water bottle.',
        ]);

        // Found item for search/filter test
        Item::create([
            'user_id' => $this->testUser->id,
            'category_id' => $electronics->id,
            'reference' => 'ITM-2026-0002',
            'type' => 'found',
            'status' => 'open',
            'title' => 'Silver Dell XPS 13',
            'reported_date' => now()->subDays(5)->toDateString(),
            'location' => 'Engineering Block A',
            'specific_spot' => 'Computer Lab',
            'description' => 'A silver Dell laptop.',
        ]);

        $this->actingAs($this->testUser);
    }

    #[DataProvider('frontendRoutesProvider')]
    public function test_frontend_preview_page_renders_successfully(
        string $uri,
        string $expectedText
    ): void {
        if (str_starts_with($uri, '/admin')) {
            $this->testUser->forceFill(['role' => User::ROLE_ADMIN])->save();
        }

        $response = $this->get($uri);

        $response->assertStatus(200);
        $response->assertSee($expectedText, false);
    }

    public function test_home_page_displays_database_reports_instead_of_sample_items(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Insulated Stainless Steel Water Bottle')
            ->assertSee('Silver Dell XPS 13')
            ->assertDontSee('Black Leather Bi-Fold Wallet with University ID');
    }

    public function test_my_claims_is_database_backed_and_scoped_to_the_authenticated_user(): void
    {
        $item = Item::findOrFail(1);
        $otherUser = User::factory()->create();

        $ownClaim = Claim::create([
            'claim_ref' => 'CLM-TEST-OWN',
            'user_id' => $this->testUser->id,
            'item_id' => $item->id,
            'verification_answer' => 'private own verification answer',
            'campus_id' => 'CS-TEST-0001',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'private own proof description',
            'proof_image_path' => 'private/own-proof.jpg',
            'reviewer_note' => 'private own reviewer note',
            'status' => 'pending',
        ]);

        $otherClaim = Claim::create([
            'claim_ref' => 'CLM-TEST-OTHER',
            'user_id' => $otherUser->id,
            'item_id' => $item->id,
            'verification_answer' => 'private other verification answer',
            'campus_id' => 'CS-TEST-0002',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'private other proof description',
            'proof_image_path' => 'private/other-proof.jpg',
            'status' => 'approved',
        ]);

        $response = $this->get('/my-claims');

        $response->assertOk();
        $response->assertSee('CLM-TEST-OWN');
        $response->assertDontSee('CLM-TEST-OTHER');
        $response->assertDontSee('private own verification answer');
        $response->assertDontSee('private/own-proof.jpg');

        $detail = $this->get('/backend/claims/'.$ownClaim->id);
        $detail->assertOk();
        $detail->assertSee('CLM-TEST-OWN');
        $detail->assertDontSee('private own verification answer');
        $detail->assertDontSee('private own proof description');
        $detail->assertDontSee('private own reviewer note');
        $detail->assertDontSee('private/own-proof.jpg');
        $this->get('/backend/claims/'.$otherClaim->id)->assertForbidden();
    }

    public function test_my_claims_are_paginated(): void
    {
        $item = Item::findOrFail(1);

        for ($index = 1; $index <= 11; $index++) {
            Claim::create([
                'claim_ref' => 'CLM-PAGE-'.$index,
                'user_id' => $this->testUser->id,
                'item_id' => $item->id,
                'verification_answer' => 'private answer '.$index,
                'campus_id' => 'CS-PAGE-'.$index,
                'lost_timeframe' => 'Yesterday',
                'proof_description' => 'private proof '.$index,
                'status' => 'pending',
            ]);
        }

        $firstPage = $this->get('/my-claims');
        $firstPage->assertOk();
        $firstPage->assertViewHas('claims', function ($claims) {
            return $claims->count() === 10
                && $claims->total() === 11
                && $claims->hasPages();
        });

        $this->get('/my-claims?page=2')
            ->assertOk()
            ->assertSee('CLM-PAGE-11');
    }

    public function test_my_items_page_displays_the_authenticated_students_database_reports(): void
    {
        $response = $this->get('/my-items');

        $response->assertOk()
            ->assertSee('ITM-2026-0001')
            ->assertSee('Insulated Stainless Steel Water Bottle')
            ->assertSee('Accessories')
            ->assertSee('Central Library')
            ->assertSee('Open')
            ->assertSee('ITM-2026-0002')
            ->assertSee('Silver Dell XPS 13')
            ->assertSee('Found')
            ->assertSee('action="'.route('items.update', 1).'"', false)
            ->assertSee('name="status" value="returned"', false)
            ->assertDontSee('data-preview-form');
    }

    public function test_my_items_page_shows_an_empty_state_for_a_student_without_reports(): void
    {
        $studentWithoutItems = User::factory()->create();
        $response = $this->actingAs($studentWithoutItems)->get('/my-items');

        $response->assertOk()
            ->assertSee('You have not submitted any lost or found item reports yet.')
            ->assertDontSee('Insulated Stainless Steel Water Bottle')
            ->assertDontSee('Silver Dell XPS 13');
    }

    public function test_my_items_page_does_not_show_another_students_reports(): void
    {
        $anotherStudent = User::factory()->create();
        Item::create([
            'user_id' => $anotherStudent->id,
            'category_id' => Category::firstOrFail()->id,
            'reference' => 'ITM-OTHER-STUDENT',
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Private report from another student',
            'reported_date' => now()->toDateString(),
            'location' => 'Main Auditorium',
            'description' => 'This report belongs to another student.',
        ]);

        $response = $this->get('/my-items');

        $response->assertOk()
            ->assertSee('Insulated Stainless Steel Water Bottle')
            ->assertDontSee('Private report from another student')
            ->assertDontSee('ITM-OTHER-STUDENT');

        $response->assertViewHas('myItems', function ($items) {
            return $items->count() === 2
                && $items->every(fn (Item $item) => $item->user_id === $this->testUser->id);
        });
    }

    public function test_student_dashboard_counts_and_recent_records_are_scoped_to_the_authenticated_user(): void
    {
        $ownItem = Item::findOrFail(1);
        Item::create([
            'user_id' => $this->testUser->id,
            'category_id' => Category::firstOrFail()->id,
            'reference' => 'ITM-DASH-RETURNED',
            'type' => 'lost',
            'status' => 'returned',
            'title' => 'Returned item belonging to current user',
            'reported_date' => now()->toDateString(),
            'location' => 'Main Library',
            'description' => 'A returned dashboard test item.',
        ]);
        $otherUser = User::factory()->create();
        $otherItem = Item::create([
            'user_id' => $otherUser->id,
            'category_id' => Category::firstOrFail()->id,
            'reference' => 'ITM-OTHER-0001',
            'type' => 'found',
            'status' => 'returned',
            'title' => 'Other user private dashboard item',
            'reported_date' => now()->toDateString(),
            'location' => 'Private location',
            'description' => 'Not owned by the authenticated user.',
        ]);

        foreach ([
            ['CLM-DASH-PENDING', $this->testUser->id, $ownItem->id, 'pending'],
            ['CLM-DASH-REVIEW', $this->testUser->id, $ownItem->id, 'under_review'],
            ['CLM-DASH-APPROVED', $this->testUser->id, $ownItem->id, 'approved'],
            ['CLM-DASH-OTHER', $otherUser->id, $otherItem->id, 'pending'],
        ] as [$claimRef, $userId, $itemId, $status]) {
            Claim::create([
                'claim_ref' => $claimRef,
                'user_id' => $userId,
                'item_id' => $itemId,
                'verification_answer' => 'private verification answer',
                'campus_id' => 'CS-DASH-0001',
                'lost_timeframe' => 'Yesterday',
                'proof_description' => 'Dashboard test proof',
                'status' => $status,
            ]);
        }

        $response = $this->get('/dashboard');

        $response->assertOk()
            ->assertSee('Total Reports')
            ->assertSee('Items Found')
            ->assertSee('Active Claims')
            ->assertSee('Claim Approved')
            ->assertSee('CLM-DASH-APPROVED')
            ->assertDontSee('Other user private dashboard item')
            ->assertDontSee('CLM-DASH-OTHER')
            ->assertDontSee('Pickup Code');

        $response->assertViewHas('stats', function (array $stats) {
            return $stats === [
                'total_reports' => 3,
                'active_claims' => 2,
                'items_found' => 1,
                'returned' => 1,
            ];
        });
        $response->assertViewHas('myItems', fn ($items) => $items->count() === 3);
        $response->assertViewHas('myClaims', fn ($claims) => $claims->count() === 2);
    }

    public function test_student_dashboard_shows_empty_states_and_zero_counts_for_user_without_records(): void
    {
        $userWithoutRecords = User::factory()->create();
        $response = $this->actingAs($userWithoutRecords)->get('/dashboard');

        $response->assertOk()
            ->assertSee('You have not reported any items yet.')
            ->assertSee('You have not submitted any ownership claims yet.')
            ->assertSee('No pickup information yet')
            ->assertDontSee('Claim Approved')
            ->assertDontSee('Insulated Stainless Steel Water Bottle');

        $response->assertViewHas('stats', function (array $stats) {
            return $stats === [
                'total_reports' => 0,
                'active_claims' => 0,
                'items_found' => 0,
                'returned' => 0,
            ];
        });
        $response->assertViewHas('myItems', fn ($items) => $items->isEmpty());
        $response->assertViewHas('myClaims', fn ($claims) => $claims->isEmpty());
    }

    public static function frontendRoutesProvider(): array
    {
        return [
            'home' => ['/', 'Lost something on campus?'],
            'items index' => ['/items', 'Browse Campus Items'],
            'items filtered' => ['/items?type=found&q=Dell', 'Silver Dell XPS 13'],
            'items sorted oldest' => ['/items?sort=oldest', 'Insulated Stainless Steel Water Bottle'],
            'items empty state' => ['/items?q=nonexistent123', 'No matching lost or found items'],
            'items create' => ['/items/create', 'Report a Lost or Found Item'],
            'items show' => ['/items/1', 'Protected by Claim Verification'],
            'items edit' => ['/items/1/edit', 'Edit Item Report'],
            'login' => ['/login', 'Sign in to CampusTrace'],
            'register' => ['/register', 'Create your campus account'],
            'forgot password' => ['/forgot-password', 'Reset your password'],
            'reset password' => ['/reset-password/preview-token', 'Choose a new password'],
            'student dashboard' => ['/dashboard', 'Welcome back,'],
            'student my items' => ['/my-items', 'My Reported Items'],
            'student my claims' => ['/my-claims', 'My Ownership Claims'],
            'student profile' => ['/profile', 'Profile & Notification Settings'],
            'admin dashboard' => ['/admin', 'Priority Verification Queue'],
            'admin items' => ['/admin/items', 'Items Moderation'],
            'admin items filtered' => ['/admin/items?category=electronics', 'Silver Dell XPS 13'],
            'admin items empty' => ['/admin/items?q=nonexistent123', 'No items match your current filter criteria.'],
            'admin categories' => ['/admin/categories', 'Item Categories Management'],
            'admin users' => ['/admin/users', 'Campus Users Directory'],
            'admin users filtered' => ['/admin/users?role=Admin', 'Campus Users Directory'],
        ];
    }
}
