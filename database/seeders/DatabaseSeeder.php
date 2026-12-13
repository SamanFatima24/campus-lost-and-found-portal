<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics'],
            ['name' => 'Student IDs & Cards', 'slug' => 'id-cards'],
            ['name' => 'Bags & Backpacks', 'slug' => 'bags'],
            ['name' => 'Keys & Access Fobs', 'slug' => 'keys'],
            ['name' => 'Books & Notes', 'slug' => 'books'],
            ['name' => 'Accessories', 'slug' => 'accessories'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}