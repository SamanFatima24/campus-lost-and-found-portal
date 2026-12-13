<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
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
            ->get('/items/' . $this->item->id . '/edit');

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
            ->put('/items/' . $this->item->id, []);

        $response->assertForbidden();
    }

    public function test_user_cannot_delete_another_users_item(): void
    {
        $anotherUser = User::factory()->create();

        $response = $this->actingAs($anotherUser)
            ->delete('/items/' . $this->item->id);

        $response->assertForbidden();

        $this->assertDatabaseHas('items', [
            'id' => $this->item->id,
        ]);
    }
}