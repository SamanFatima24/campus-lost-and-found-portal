<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    public function test_guests_are_redirected_from_every_admin_route(): void
    {
        $claim = $this->createClaim();

        foreach ($this->adminRoutes($claim) as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_students_receive_forbidden_on_every_admin_route(): void
    {
        $student = User::factory()->create();
        $claim = $this->createClaim();

        foreach ($this->adminRoutes($claim) as $uri) {
            $this->actingAs($student)
                ->get($uri)
                ->assertForbidden();
        }
    }

    public function test_staff_and_admin_can_access_admin_pages(): void
    {
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);
        $claim = $this->createClaim();

        foreach ([$staff, $admin] as $user) {
            foreach ($this->adminRoutes($claim) as $uri) {
                $response = $this->actingAs($user)->get($uri);

                if ($user->isStaff() && $uri === '/admin/users') {
                    $response->assertForbidden();

                    continue;
                }

                $response->assertOk();

                if ($uri === '/admin') {
                    $response->assertSee('Back to Website');
                    $response->assertSee('href="'.route('home').'"', false);

                    if ($user->isStaff()) {
                        $response->assertDontSee('href="'.route('admin.users.index').'"', false);
                    }
                }
            }
        }
    }

    public function test_admin_desk_navbar_link_is_only_visible_to_authorized_users(): void
    {
        $student = User::factory()->create();
        $staff = $this->createUserWithRole(User::ROLE_STAFF);
        $admin = $this->createUserWithRole(User::ROLE_ADMIN);

        $this->actingAs($student)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('Admin Desk');

        foreach ([$staff, $admin] as $authorizedUser) {
            $this->actingAs($authorizedUser)
                ->get(route('home'))
                ->assertOk()
                ->assertSee('Admin Desk');
        }
    }

    private function adminRoutes(Claim $claim): array
    {
        return [
            '/admin',
            '/admin/claims',
            '/admin/claims/'.$claim->id,
            '/admin/items',
            '/admin/categories',
            '/admin/users',
        ];
    }

    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function createClaim(): Claim
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics-'.uniqid(),
        ]);
        $item = Item::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reference' => 'ITM-'.uniqid(),
            'type' => 'found',
            'status' => 'open',
            'title' => 'Black Laptop Sleeve',
            'reported_date' => '2026-12-12',
            'location' => 'Central Library',
            'specific_spot' => 'Desk 18',
            'description' => 'A black laptop sleeve.',
            'verification_question' => 'What sticker is inside?',
            'verification_answer' => 'A blue Linux sticker',
        ]);

        return Claim::create([
            'claim_ref' => 'CLM-'.uniqid(),
            'user_id' => $user->id,
            'item_id' => $item->id,
            'verification_answer' => 'A blue Linux sticker',
            'campus_id' => 'CS-2026-0419',
            'lost_timeframe' => 'Dec 12 around 2 PM',
            'proof_description' => 'I purchased this sleeve and have the receipt.',
            'status' => 'pending',
        ]);
    }
}
