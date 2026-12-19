<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use Illuminate\Database\Seeder;

class MenuCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'drinks', 'name' => 'Drinks', 'sort_order' => 1, 'is_active' => true],
            ['slug' => 'tasting', 'name' => 'Christmas & Tapas', 'sort_order' => 2, 'is_active' => true],
            ['slug' => 'wine', 'name' => 'Vine', 'sort_order' => 3, 'is_active' => true],
            ['slug' => 'cocktails', 'name' => 'Cocktails', 'sort_order' => 4, 'is_active' => true],
            ['slug' => 'alacarte', 'name' => 'À la Carte', 'sort_order' => 5, 'is_active' => true],
        ];

        foreach ($categories as $cat) {
            MenuCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}

