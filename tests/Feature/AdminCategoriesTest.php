<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Tests\TestCase;

class AdminCategoriesTest extends TestCase
{
    public function test_admin_categories_page_lists_database_categories_and_open_report_counts(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $category = Category::create([
            'name' => 'Lab Equipment',
            'slug' => 'lab-equipment',
            'short' => 'LB',
        ]);
        $this->createItem($admin, $category, 'ITM-CAT-LIST-01', 'open');
        $this->createItem($admin, $category, 'ITM-CAT-LIST-02', 'returned');

        $response = $this->actingAs($admin)->get(route('admin.categories.index'));

        $response->assertOk()
            ->assertSee('Lab Equipment')
            ->assertSee('/lab-equipment')
            ->assertSee('LB')
            ->assertSee('1 active listings')
            ->assertSee(route('admin.categories.store'), false);

        $response->assertViewHas('categories', fn ($categories) => $categories->count() === 1);
    }

    public function test_admin_can_create_a_category_with_a_unique_slug_and_badge_code(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Lab Equipment',
            'short' => 'lb',
        ]);

        $response->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Category created successfully.');

        $category = Category::where('name', 'Lab Equipment')->firstOrFail();
        $this->assertSame('lab-equipment', $category->slug);
        $this->assertSame('LB', $category->short);
    }

    public function test_category_creation_rejects_case_insensitive_duplicate_names(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'short' => 'EL',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.categories.index'))
            ->post(route('admin.categories.store'), [
                'name' => 'electronics',
                'short' => 'EL',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_admin_can_edit_category_name_and_badge_without_changing_item_relationships(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $category = Category::create([
            'name' => 'Books',
            'slug' => 'books',
            'short' => 'BK',
        ]);
        $item = $this->createItem($admin, $category, 'ITM-CAT-EDIT-01');

        $response = $this->actingAs($admin)->put(
            route('admin.categories.update', $category),
            ['name' => 'Study Materials', 'short' => 'SM']
        );

        $response->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Category updated successfully.');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Study Materials',
            'slug' => 'study-materials',
            'short' => 'SM',
        ]);
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_category_deletion_preserves_categories_used_by_reports_and_allows_unused_categories(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $usedCategory = Category::create([
            'name' => 'Documents',
            'slug' => 'documents',
            'short' => 'DO',
        ]);
        $item = $this->createItem($admin, $usedCategory, 'ITM-CAT-DELETE-01');
        $unusedCategory = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'short' => 'AC',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $usedCategory))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error', 'This category is used by existing reports and cannot be deleted.');

        $this->assertDatabaseHas('categories', ['id' => $usedCategory->id]);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'category_id' => $usedCategory->id]);

        $this->delete(route('admin.categories.destroy', $unusedCategory))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Category deleted successfully.');

        $this->assertDatabaseMissing('categories', ['id' => $unusedCategory->id]);
        $this->assertDatabaseHas('items', ['id' => $item->id]);
    }

    public function test_students_cannot_access_or_modify_categories(): void
    {
        $student = User::factory()->create();
        $category = Category::create([
            'name' => 'Documents',
            'slug' => 'documents',
            'short' => 'DO',
        ]);

        $this->actingAs($student)
            ->get(route('admin.categories.index'))
            ->assertForbidden();

        $this->post(route('admin.categories.store'), [
            'name' => 'New Category',
            'short' => 'NC',
        ])->assertForbidden();

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Changed Category',
            'short' => 'CC',
        ])->assertForbidden();

        $this->delete(route('admin.categories.destroy', $category))
            ->assertForbidden();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Documents',
        ]);
        $this->assertDatabaseCount('categories', 1);
    }

    public function test_staff_can_use_the_categories_page_through_existing_admin_gate(): void
    {
        $staff = $this->createUserWithRole(User::ROLE_STAFF);

        $this->actingAs($staff)
            ->get(route('admin.categories.index'))
            ->assertOk();
    }

    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function createItem(User $user, Category $category, string $reference, string $status = 'open'): Item
    {
        return Item::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reference' => $reference,
            'type' => 'lost',
            'status' => $status,
            'title' => 'Category test report',
            'reported_date' => now()->toDateString(),
            'location' => 'Central Library',
            'description' => 'A report used to test category management.',
        ]);
    }
}
