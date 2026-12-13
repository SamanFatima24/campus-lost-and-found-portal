<?php

namespace Tests\Feature;

use App\Models\Category;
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
        $response = $this->get($uri);

        $response->assertStatus(200);
        $response->assertSee($expectedText, false);
    }

    public function test_home_page_uses_local_photographs_for_all_demo_items(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        foreach ([
            'laptop-sleeve.jpg',
            'leather-wallet.jpg',
            'wireless-earbuds.jpg',
            'metal-keys.jpg',
            'navy-backpack.jpg',
            'green-water-bottle.jpg',
        ] as $photo) {
            $response->assertSee($photo, false);
        }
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
            'claim create' => ['/items/1/claim', 'Submit Ownership Verification Claim'],
            'login' => ['/login', 'Sign in to CampusTrace'],
            'register' => ['/register', 'Create your campus account'],
            'forgot password' => ['/forgot-password', 'Reset your password'],
            'reset password' => ['/reset-password/preview-token', 'Choose a new password'],
            'student dashboard' => ['/dashboard', 'Welcome back, Saman Fatima'],
            'student my items' => ['/my-items', 'My Reported Items'],
            'student my claims' => ['/my-claims', 'My Ownership Claims'],
            'student profile' => ['/profile', 'Profile & Notification Settings'],
            'admin dashboard' => ['/admin', 'Priority Verification Queue'],
            'admin claims index' => ['/admin/claims', 'Claim Verification Queue'],
            'admin claims filtered' => ['/admin/claims?status=pending', 'CLM-2026-0145'],
            'admin claims show' => ['/admin/claims/2', 'Claim Verification Review'],
            'admin items' => ['/admin/items', 'Items Moderation'],
            'admin items filtered' => ['/admin/items?category=electronics', 'Silver Dell XPS 13'],
            'admin items empty' => ['/admin/items?q=nonexistent123', 'No items match your current filter criteria.'],
            'admin categories' => ['/admin/categories', 'Item Categories Management'],
            'admin users' => ['/admin/users', 'Campus Users Directory'],
            'admin users filtered' => ['/admin/users?role=Admin', 'Campus Security Desk'],
        ];
    }
}
