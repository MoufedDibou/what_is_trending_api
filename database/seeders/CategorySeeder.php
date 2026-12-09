<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Discovery\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_ar' => 'طعام', 'name_en' => 'Food', 'slug' => 'food', 'icon' => 'utensils', 'sort_order' => 1],
            ['name_ar' => 'شراب', 'name_en' => 'Drinks', 'slug' => 'drinks', 'icon' => 'coffee', 'sort_order' => 2],
            ['name_ar' => 'ملابس', 'name_en' => 'Clothing', 'slug' => 'clothing', 'icon' => 'shirt', 'sort_order' => 3],
            ['name_ar' => 'منسوجات', 'name_en' => 'Textiles', 'slug' => 'textiles', 'icon' => 'layers', 'sort_order' => 4],
            ['name_ar' => 'ماركات', 'name_en' => 'Brands', 'slug' => 'brands', 'icon' => 'tag', 'sort_order' => 5],
            ['name_ar' => 'معالم سياحية', 'name_en' => 'Tourist Sites', 'slug' => 'tourist-sites', 'icon' => 'landmark', 'sort_order' => 6],
            ['name_ar' => 'طبيعة', 'name_en' => 'Nature', 'slug' => 'nature', 'icon' => 'trees', 'sort_order' => 7],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}