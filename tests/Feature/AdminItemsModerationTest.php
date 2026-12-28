<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminItemsModerationTest extends TestCase
{
    public function test_admin_items_page_displays_real_report_details_and_available_images(): void
    {
        Storage::fake('public');
        $admin = $this->createUserWithRole(User::ROLE_ADMIN, ['name' => 'Desk Administrator']);
        $reporter = User::factory()->create([
            'name' => 'Report Owner',
            'email' => 'report.owner@example.com',
            'campus_id' => 'REPORT-OWNER-ID',
            'phone' => '+1 555 0101',
        ]);
        $category = $this->createCategory('Electronics', 'electronics');
        Storage::disk('public')->put('items/moderation-laptop.jpg', 'image-data');

        $item = $this->createItem($reporter, $category, [
            'reference' => 'ITM-MOD-0001',
            'title' => 'Silver Laptop Charger',
            'type' => 'found',
            'status' => 'open',
            'description' => 'A silver charger left in the engineering lab.',
            'location' => 'Engineering Block A',
            'reported_date' => '2026-12-20',
            'image_path' => 'items/moderation-laptop.jpg',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.items.index'));
        $imageUrl = Storage::disk('public')->url('items/moderation-laptop.jpg');

        $response->assertOk()
            ->assertSee('ITM-MOD-0001')
            ->assertSee('Silver Laptop Charger')
            ->assertSee('A silver charger left in the engineering lab.')
            ->assertSee('Found')
            ->assertSee('Electronics')
            ->assertSee('Engineering Block A')
            ->assertSee('Dec 20, 2026')
            ->assertSee('Open')
            ->assertSee('Report Owner')
            ->assertDontSee('report.owner@example.com')
            ->assertDontSee('REPORT-OWNER-ID')
            ->assertDontSee('+1 555 0101')
            ->assertSee($imageUrl, false)
            ->assertSee(route('items.show', $item), false)
            ->assertSee('Archiving is not supported by the current item schema.')
            ->assertDontSee('Black Leather Bi-Fold Wallet with University ID');
    }

    public function test_authorized_staff_can_see_reporter_name_without_other_profile_details(): void
    {
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $reporter = User::factory()->create([
            'name' => 'Staff-visible Reporter',
            'email' => 'staff-visible@example.com',
            'campus_id' => 'STAFF-VISIBLE-ID',
            'phone' => '+1 555 0102',
        ]);
        $category = $this->createCategory('Accessories', 'accessories');
        $this->createItem($reporter, $category, [
            'reference' => 'ITM-STAFF-PRIVACY-01',
            'title' => 'Found Water Bottle',
        ]);

        $this->actingAs($staff)
            ->get(route('admin.items.index'))
            ->assertOk()
            ->assertSee('Staff-visible Reporter')
            ->assertDontSee('staff-visible@example.com')
            ->assertDontSee('STAFF-VISIBLE-ID')
            ->assertDontSee('+1 555 0102');
    }

    public function test_existing_search_and_filters_query_real_items(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $electronics = $this->createCategory('Electronics', 'electronics');
        $books = $this->createCategory('Books', 'books');
        $target = $this->createItem($admin, $electronics, [
            'reference' => 'ITM-MOD-FILTER-01',
            'title' => 'Bluetooth Headphones',
            'type' => 'found',
            'status' => 'open',
        ]);
        $other = $this->createItem($admin, $books, [
            'reference' => 'ITM-MOD-FILTER-02',
            'title' => 'Lost Notebook',
            'type' => 'lost',
            'status' => 'returned',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.items.index', [
            'q' => 'Bluetooth',
            'type' => 'found',
            'category' => 'electronics',
            'status' => 'open',
        ]));

        $response->assertOk()
            ->assertSee('Bluetooth Headphones')
            ->assertDontSee('Lost Notebook');
        $response->assertViewHas('items', function ($items) use ($target, $other) {
            return $items->count() === 1 && $items->first()['id'] === $target->id
                && $items->first()['id'] !== $other->id;
        });
    }

    public function test_admin_and_staff_can_update_only_supported_item_statuses(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $category = $this->createCategory('Documents', 'documents');
        $item = $this->createItem($admin, $category, [
            'reference' => 'ITM-MOD-STATUS-01',
            'status' => 'open',
        ]);
        $claim = Claim::create([
            'claim_ref' => 'CLM-MOD-STATUS-01',
            'user_id' => $staff->id,
            'item_id' => $item->id,
            'verification_answer' => 'Private answer',
            'campus_id' => 'CS-MOD-0001',
            'lost_timeframe' => 'Yesterday',
            'proof_description' => 'Private proof detail.',
            'status' => 'pending',
        ]);

        $this->actingAs($staff)
            ->patch(route('admin.items.status.update', $item), ['status' => 'claimed'])
            ->assertRedirect()
            ->assertSessionHas('success', 'Item status updated successfully.');

        $this->assertSame('claimed', $item->fresh()->status);
        $this->assertSame('pending', $claim->fresh()->status);

        $this->patch(route('admin.items.status.update', $item), ['status' => 'archived'])
            ->assertRedirect()
            ->assertSessionHasErrors('status');

        $this->assertSame('claimed', $item->fresh()->status);
    }

    public function test_students_are_forbidden_from_listing_or_moderating_items(): void
    {
        $student = User::factory()->create();
        $category = $this->createCategory('Bags', 'bags');
        $item = $this->createItem($student, $category, [
            'reference' => 'ITM-MOD-DENY-01',
            'status' => 'open',
        ]);

        $this->actingAs($student)
            ->get(route('admin.items.index'))
            ->assertForbidden();

        $this->patch(route('admin.items.status.update', $item), ['status' => 'returned'])
            ->assertForbidden();

        $this->assertSame('open', $item->fresh()->status);
    }

    public function test_staff_can_confirm_found_item_office_receipt_once(): void
    {
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $category = $this->createCategory('Documents', 'documents');

        foreach ([$staff, $admin] as $index => $reviewer) {
            $item = $this->createItem($reviewer, $category, [
                'reference' => 'ITM-RECEIPT-0'.($index + 1),
                'type' => 'found',
                'status' => 'open',
            ]);

            if ($index === 0) {
                $this->actingAs($reviewer)
                    ->get(route('admin.items.index'))
                    ->assertOk()
                    ->assertSee('Confirm Office Receipt');
            }

            $this->actingAs($reviewer)
                ->post(route('admin.items.receipt.confirm', $item))
                ->assertRedirect()
                ->assertSessionHas('success', 'Physical Found item receipt recorded successfully.');

            $this->assertNotNull($item->fresh()->received_at);
            $this->assertSame($reviewer->id, $item->fresh()->received_by);
            $this->assertSame('open', $item->fresh()->status);

            if ($reviewer->isStaff()) {
                $this->actingAs($reviewer)
                    ->post(route('admin.items.receipt.confirm', $item))
                    ->assertSessionHasErrors('receipt');
            }
        }
    }

    public function test_lost_reports_cannot_be_confirmed_as_received_found_items(): void
    {
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $category = $this->createCategory('Documents', 'lost-receipt-documents');
        $item = $this->createItem($staff, $category, [
            'reference' => 'ITM-LOST-RECEIPT-01',
            'type' => 'lost',
            'status' => 'open',
        ]);

        $this->actingAs($staff)
            ->post(route('admin.items.receipt.confirm', $item))
            ->assertSessionHasErrors('receipt');

        $this->assertNull($item->fresh()->received_at);
        $this->assertNull($item->fresh()->received_by);
    }

    public function test_students_cannot_confirm_found_item_office_receipt(): void
    {
        $student = User::factory()->create();
        $category = $this->createCategory('Accessories', 'receipt-accessories');
        $item = $this->createItem($student, $category, [
            'reference' => 'ITM-RECEIPT-DENY-01',
            'type' => 'found',
            'status' => 'open',
        ]);

        $this->actingAs($student)
            ->post(route('admin.items.receipt.confirm', $item))
            ->assertForbidden();

        $this->assertNull($item->fresh()->received_at);
        $this->assertNull($item->fresh()->received_by);
    }

    private function createUserWithRole(string $role, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function createCategory(string $name, string $slug): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => $slug,
        ]);
    }

    private function createItem(User $user, Category $category, array $attributes = []): Item
    {
        return Item::create(array_merge([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reference' => 'ITM-MOD-'.uniqid(),
            'type' => 'lost',
            'status' => 'open',
            'title' => 'Moderation test item',
            'reported_date' => '2026-12-20',
            'location' => 'Central Library',
            'description' => 'A report for moderation testing.',
        ], $attributes));
    }
}
