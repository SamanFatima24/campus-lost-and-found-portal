<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Tests\TestCase;

class AdminLayoutTest extends TestCase
{
    public function test_admin_layout_shows_zero_pending_claims_on_admin_pages(): void
    {
        $admin = $this->createAdmin();

        foreach ($this->adminPages() as $uri) {
            $this->actingAs($admin)
                ->get($uri)
                ->assertOk()
                ->assertSee('>0</span>', false)
                ->assertSee('Claim Queue (0)');
        }
    }

    public function test_admin_layout_counts_only_pending_claims_on_admin_pages(): void
    {
        $admin = $this->createAdmin();
        $claimant = User::factory()->create();
        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics-layout-test',
        ]);
        $item = Item::create([
            'user_id' => $claimant->id,
            'category_id' => $category->id,
            'reference' => 'ITM-LAYOUT-001',
            'type' => 'found',
            'status' => 'open',
            'title' => 'Test Device',
            'reported_date' => now()->toDateString(),
            'location' => 'Central Library',
            'description' => 'A device for the Admin layout test.',
        ]);

        foreach (['pending', 'pending', 'under_review', 'approved', 'rejected'] as $index => $status) {
            Claim::create([
                'claim_ref' => 'CLM-LAYOUT-'.strtoupper($status).'-'.$index,
                'user_id' => $claimant->id,
                'item_id' => $item->id,
                'verification_answer' => 'Test verification answer',
                'campus_id' => 'CS-LAYOUT-'.str_pad((string) $index, 4, '0', STR_PAD_LEFT),
                'lost_timeframe' => 'Yesterday',
                'proof_description' => 'Test proof description.',
                'status' => $status,
            ]);
        }

        foreach ($this->adminPages() as $uri) {
            $this->actingAs($admin)
                ->get($uri)
                ->assertOk()
                ->assertSee('>2</span>', false)
                ->assertSee('Claim Queue (2)');
        }
    }

    private function adminPages(): array
    {
        return [
            '/admin',
            '/admin/claims',
            '/admin/items',
            '/admin/categories',
            '/admin/users',
        ];
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        return $admin;
    }
}
