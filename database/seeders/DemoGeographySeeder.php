<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Geography\Models\{City, Country, Governorate, Village};
use Modules\Discovery\Models\{Attraction, AttractionImage, Category};

class DemoGeographySeeder extends Seeder
{
    public function run(): void
    {
        $syria = Country::where('slug', 'syria')->firstOrFail();

        $hama = Governorate::create([
            'country_id' => $syria->id, 'name_ar' => 'حماة', 'name_en' => 'Hama',
            'slug' => 'hama', 'is_active' => true, 'sort_order' => 1,
        ]);

        $hamaCity = City::create([
            'governorate_id' => $hama->id, 'name_ar' => 'مدينة حماة', 'name_en' => 'Hama City',
            'slug' => 'hama-city', 'is_active' => true,
        ]);

        $food = Category::where('slug', 'food')->firstOrFail();

        $attraction = Attraction::create([
            'attractable_type' => 'city', 'attractable_id' => $hamaCity->id,
            'category_id' => $food->id,
            'title_ar' => 'حلاوة الجبن', 'title_en' => 'Halawet el-Jibn',
            'description_ar' => 'حلوى تقليدية تشتهر بها حماة، مصنوعة من الجبن الحلو والقطر.',
            'description_en' => 'Traditional sweet from Hama, made of sweet cheese and syrup.',
            'address_ar' => 'سوق الحميدية، حماة', 'address_en' => 'Al-Hamidiya Market, Hama',
            'phone' => '+963 33 123456',
            'is_published' => true,
        ]);

        AttractionImage::create([
            'attraction_id' => $attraction->id,
            'path' => 'demo/halawet.jpg',
            'is_primary' => true, 'sort_order' => 0,
        ]);
    }
}