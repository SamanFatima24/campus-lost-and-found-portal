<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\CategoriesSeeder;
use Tests\TestCase;

class ItemBackendTest extends TestCase
{
    protected User $user;

    protected Category $category;

    protected Item $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $this->item = Item::create([
            'user_id' => $this->user->id,
            'category_id' => $this->category->id,
            'reference' => 'ITM-2026-9001',
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Silver Laptop',
            'reported_date' => now()->toDateString(),
            'location' => 'Central Library',
            'description' => 'A silver laptop.',
        ]);
    }

    public function test_search_finds_item_by_title(): void
    {
        $response = $this->get('/items?q=Silver');

        $response->assertOk();
        $response->assertSee('Silver Laptop');
    }

    public function test_report_item_form_lists_categories_from_the_database(): void
    {
        Category::create([
            'name' => 'Campus Supplies',
            'slug' => 'campus-supplies',
        ]);

        $response = $this->actingAs($this->user)->get('/items/create');

        $response->assertOk()
            ->assertSee('<option value="electronics"', false)
            ->assertSee('<option value="campus-supplies"', false)
            ->assertSee('Campus Supplies');
    }

    public function test_item_report_submission_is_limited_per_authenticated_user(): void
    {
        $payload = fn (int $attempt): array => [
            'type' => 'lost',
            'title' => 'Rate limited report '.$attempt,
            'category_id' => 'electronics',
            'reported_date' => '2026-12-22',
            'location' => 'Central Library',
            'description' => 'A report submitted for rate-limit testing.',
        ];

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->actingAs($this->user)
                ->post(route('items.store'), $payload($attempt))
                ->assertRedirect()
                ->assertSessionHas('success');
        }

        $this->actingAs($this->user)
            ->post(route('items.store'), $payload(6))
            ->assertStatus(429)
            ->assertSeeText('too many item reports');

        $this->assertSame(
            5,
            Item::where('user_id', $this->user->id)
                ->where('title', 'like', 'Rate limited report %')
                ->count()
        );

        $otherUser = User::factory()->create();
        $this->actingAs($otherUser)
            ->post(route('items.store'), $payload(7))
            ->assertRedirect()
            ->assertSessionHas('success');
    }

    public function test_found_item_submission_shows_office_drop_off_instructions(): void
    {
        $message = 'Found item report submitted successfully. Please submit the physical item to the University Lost and Found Office as soon as possible. University staff will keep it safe until its rightful owner claims it.';

        $response = $this->actingAs($this->user)
            ->post(route('items.store'), [
                'type' => 'found',
                'title' => 'Found blue notebook',
                'category_id' => $this->category->slug,
                'reported_date' => now()->toDateString(),
                'location' => 'Central Library',
                'description' => 'A blue notebook found near the entrance.',
            ]);

        $response->assertRedirect()
            ->assertSessionHas('success', $message);

        $this->get($response->headers->get('Location'))
            ->assertOk()
            ->assertSee($message);
    }

    public function test_category_seeder_is_idempotent_and_preserves_existing_categories(): void
    {
        Category::create([
            'name' => 'Legacy Category',
            'slug' => 'legacy-category',
        ]);

        $this->seed(CategoriesSeeder::class);
        $this->seed(CategoriesSeeder::class);

        $this->assertSame(1, Category::where('slug', 'electronics')->count());
        $this->assertDatabaseHas('categories', [
            'slug' => 'documents',
            'name' => 'Documents',
        ]);
        $this->assertDatabaseHas('categories', [
            'slug' => 'clothing',
            'name' => 'Clothing',
        ]);
        $this->assertDatabaseHas('categories', [
            'slug' => 'other',
            'name' => 'Other',
        ]);
        $this->assertDatabaseHas('categories', [
            'slug' => 'legacy-category',
            'name' => 'Legacy Category',
        ]);
    }

    public function test_type_filter_returns_matching_items(): void
    {
        $response = $this->get('/items?type=lost');

        $response->assertOk();
        $response->assertSee('Silver Laptop');

        $response = $this->get('/items?type=found');

        $response->assertOk();
        $response->assertDontSee('Silver Laptop');
    }

    public function test_invalid_type_filter_is_rejected(): void
    {
        $response = $this->get('/items?type=invalid');

        $response->assertSessionHasErrors('type');
    }

    public function test_category_filter_returns_matching_items(): void
    {
        $response = $this->get('/items?category=electronics');

        $response->assertOk();
        $response->assertSee('Silver Laptop');
    }

    public function test_user_cannot_edit_another_users_item(): void
    {
        $anotherUser = User::factory()->create();

        $response = $this->actingAs($anotherUser)
            ->get('/items/'.$this->item->id.'/edit');

        $response->assertForbidden();
    }

    public function test_guest_cannot_create_an_item(): void
    {
        auth()->logout();

        $response = $this->post('/items', []);

        $response->assertRedirect('/login');
    }

    public function test_user_cannot_update_another_users_item(): void
    {
        $anotherUser = User::factory()->create();

        $response = $this->actingAs($anotherUser)
            ->put('/items/'.$this->item->id, []);

        $response->assertForbidden();
    }

    public function test_edit_form_uses_the_database_update_route(): void
    {
        $this->actingAs($this->user)
            ->get(route('items.edit', $this->item))
            ->assertOk()
            ->assertSee('action="'.route('items.update', $this->item).'"', false)
            ->assertDontSee('data-preview-form', false);
    }

    public function test_owner_can_update_item_through_the_edit_route(): void
    {
        $this->actingAs($this->user)
            ->put(route('items.update', $this->item), [
                'type' => 'lost',
                'status' => 'open',
                'title' => 'Updated Silver Laptop',
                'category_id' => $this->category->slug,
                'location' => 'Central Library',
                'description' => 'Updated public description.',
            ])
            ->assertRedirect(route('items.show', $this->item));

        $this->assertDatabaseHas('items', [
            'id' => $this->item->id,
            'title' => 'Updated Silver Laptop',
            'description' => 'Updated public description.',
        ]);
    }

    public function test_item_without_an_uploaded_photo_does_not_use_a_preview_photo(): void
    {
        $this->item->update(['reference' => 'ITM-2026-0104']);

        $this->get(route('items.show', $this->item))
            ->assertOk()
            ->assertSee('Photograph unavailable')
            ->assertDontSee('images/items/laptop-sleeve.jpg');
    }

    public function test_public_item_cards_and_details_hide_reporter_identity(): void
    {
        $this->user->update([
            'name' => 'Private Reporter Name',
            'email' => 'private.reporter@example.com',
            'campus_id' => 'PRIVATE-CAMPUS-ID',
            'phone' => '+1 555 0100',
        ]);
        $viewer = User::factory()->create();

        foreach ([
            $this->get(route('items.index')),
            $this->get(route('items.show', $this->item)),
            $this->actingAs($viewer)->get(route('items.index')),
            $this->actingAs($viewer)->get(route('items.show', $this->item)),
        ] as $response) {
            $response->assertOk()
                ->assertSee('Silver Laptop');
            $response->assertDontSee('Private Reporter Name')
                ->assertDontSee('private.reporter@example.com')
                ->assertDontSee('PRIVATE-CAMPUS-ID')
                ->assertDontSee('+1 555 0100');
        }
    }

    public function test_item_detail_displays_actual_active_claim_count(): void
    {
        $this->item->update(['type' => 'found']);

        Claim::create([
            'claim_ref' => 'CLM-ACTIVE-0001',
            'user_id' => User::factory()->create()->id,
            'item_id' => $this->item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-9002',
            'lost_timeframe' => 'Yesterday afternoon',
            'proof_description' => 'A receipt with identifying details.',
            'status' => 'pending',
        ]);
        Claim::create([
            'claim_ref' => 'CLM-CLOSED-0001',
            'user_id' => User::factory()->create()->id,
            'item_id' => $this->item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-9003',
            'lost_timeframe' => 'Last week',
            'proof_description' => 'A prior photo showing the item.',
            'status' => 'rejected',
        ]);

        $this->get(route('items.show', $this->item))
            ->assertOk()
            ->assertSee('Open Claims on Item:</strong> 1', false);
    }

    public function test_item_with_claims_cannot_be_deleted_and_claims_are_preserved(): void
    {
        $claim = Claim::create([
            'claim_ref' => 'CLM-PRESERVE-0001',
            'user_id' => User::factory()->create()->id,
            'item_id' => $this->item->id,
            'verification_answer' => 'answer',
            'campus_id' => 'CS-2026-9004',
            'lost_timeframe' => 'Yesterday afternoon',
            'proof_description' => 'A receipt with identifying details.',
            'status' => 'pending',
        ]);

        $this->actingAs($this->user)
            ->delete(route('items.destroy', $this->item))
            ->assertStatus(409);

        $this->assertDatabaseHas('items', ['id' => $this->item->id]);
        $this->assertDatabaseHas('claims', ['id' => $claim->id]);
    }

    public function test_user_cannot_delete_another_users_item(): void
    {
        $anotherUser = User::factory()->create();

        $response = $this->actingAs($anotherUser)
            ->delete('/items/'.$this->item->id);

        $response->assertForbidden();

        $this->assertDatabaseHas('items', [
            'id' => $this->item->id,
        ]);
    }
}
