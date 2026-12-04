<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Phones, laptops, chargers, and other gadgets.'],
            ['name' => 'Personal Belongings', 'description' => 'Wallets, bags, keys, and personal items.'],
            ['name' => 'Documents', 'description' => 'IDs, certificates, papers, and school documents.'],
            ['name' => 'Clothing', 'description' => 'Clothes, jackets, uniforms, and accessories.'],
            ['name' => 'Others', 'description' => 'Items that do not fit other categories.'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}