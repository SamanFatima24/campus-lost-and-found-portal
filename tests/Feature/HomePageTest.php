<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_counts_item_types_and_displays_latest_public_items_and_categories(): void
    {
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);
        $books = Category::create([
            'name' => 'Books & Notes',
            'slug' => 'books',
        ]);
        $reporter = User::factory()->create([
            'name' => 'Private Reporter Name',
            'email' => 'private.reporter@example.com',
            'campus_id' => 'CS-2026-7654',
        ]);

        $this->createItem($reporter, $electronics, [
            'reference' => 'ITM-HOME-NEWEST',
            'type' => 'lost',
            'status' => 'returned',
            'title' => 'Newest Lost Report',
            'reported_date' => now()->toDateString(),
            'verification_question' => 'Private verification question',
            'verification_answer' => 'Private verification answer',
        ]);
        $this->createItem($reporter, $electronics, [
            'reference' => 'ITM-2026-0104',
            'type' => 'found',
            'status' => 'open',
            'title' => 'Recent Found Report',
            'reported_date' => now()->subDays(1)->toDateString(),
        ]);
        $this->createItem($reporter, $electronics, [
            'reference' => 'ITM-HOME-LOST-2',
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Recent Lost Report',
            'reported_date' => now()->subDays(2)->toDateString(),
        ]);
        $this->createItem($reporter, $electronics, [
            'reference' => 'ITM-HOME-FOUND-2',
            'type' => 'found',
            'status' => 'claimed',
            'title' => 'Claimed Found Report',
            'reported_date' => now()->subDays(3)->toDateString(),
        ]);
        $this->createItem($reporter, $books, [
            'reference' => 'ITM-HOME-LOST-3',
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Older Lost Report',
            'reported_date' => now()->subDays(4)->toDateString(),
        ]);
        $this->createItem($reporter, $books, [
            'reference' => 'ITM-HOME-FOUND-3',
            'type' => 'found',
            'status' => 'returned',
            'title' => 'Returned Found Report',
            'reported_date' => now()->subDays(5)->toDateString(),
        ]);
        $this->createItem($reporter, $books, [
            'reference' => 'ITM-HOME-OLDEST',
            'type' => 'found',
            'status' => 'open',
            'title' => 'Oldest Excluded Report',
            'reported_date' => now()->subDays(40)->toDateString(),
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Newest Lost Report')
            ->assertSee('Recent Found Report')
            ->assertSee('Electronics')
            ->assertSee('Books &amp; Notes', false)
            ->assertDontSee('Oldest Excluded Report')
            ->assertDontSee('Private Reporter Name')
            ->assertDontSee('private.reporter@example.com')
            ->assertDontSee('Private verification question')
            ->assertDontSee('Private verification answer')
            ->assertDontSee('laptop-sleeve.jpg');

        $response->assertViewHas('stats', function (array $stats) {
            return $stats === [
                'found_count' => 4,
                'lost_count' => 3,
                'returned_count' => 2,
                'category_count' => 2,
            ];
        });
        $response->assertViewHas('recentItems', function ($items) {
            return $items->count() === 6
                && $items->first()['title'] === 'Newest Lost Report'
                && $items->last()['title'] === 'Returned Found Report';
        });
        $response->assertViewHas('categories', function ($categories) {
            $counts = $categories->keyBy('slug');

            return $counts['electronics']['count'] === 4
                && $counts['books']['count'] === 3;
        });
    }

    public function test_home_page_shows_empty_states_when_no_items_or_categories_exist(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('No categories are available right now.')
            ->assertSee('No lost or found reports have been submitted yet.');
        $response->assertViewHas('stats', fn (array $stats) => $stats === [
            'found_count' => 0,
            'lost_count' => 0,
            'returned_count' => 0,
            'category_count' => 0,
        ]);
        $response->assertViewHas('categories', fn ($categories) => $categories->isEmpty());
        $response->assertViewHas('recentItems', fn ($items) => $items->isEmpty());
    }

    private function createItem(User $reporter, Category $category, array $attributes): Item
    {
        return Item::create(array_merge([
            'user_id' => $reporter->id,
            'category_id' => $category->id,
            'reference' => 'ITM-HOME-DEFAULT',
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Home page test report',
            'reported_date' => now()->toDateString(),
            'location' => 'Central Library',
            'description' => 'Public description for a test item.',
        ], $attributes));
    }
}
