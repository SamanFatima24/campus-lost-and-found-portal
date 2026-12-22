<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Phones, computers, chargers, and other electronic devices.',
            ],
            [
                'name' => 'Student IDs & Cards',
                'slug' => 'id-cards',
                'description' => 'Student identification cards and other campus cards.',
            ],
            [
                'name' => 'Documents',
                'slug' => 'documents',
                'description' => 'Books of records, papers, certificates, and other documents.',
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Personal accessories and small everyday belongings.',
            ],
            [
                'name' => 'Books & Notes',
                'slug' => 'books',
                'description' => 'Textbooks, notebooks, folders, and study materials.',
            ],
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'description' => 'Clothing, uniforms, and wearable items.',
            ],
            [
                'name' => 'Bags & Backpacks',
                'slug' => 'bags',
                'description' => 'Bags, backpacks, purses, and cases.',
            ],
            [
                'name' => 'Keys & Access Fobs',
                'slug' => 'keys',
                'description' => 'Keys, keyrings, and access fobs.',
            ],
            [
                'name' => 'Other',
                'slug' => 'other',
                'description' => 'Items that do not fit another category.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}
