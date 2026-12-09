<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Geography\Models\Country;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        Country::firstOrCreate(
            ['code' => 'SY'],
            [
                'name_ar' => 'سوريا',
                'name_en' => 'Syria',
                'slug' => 'syria',
                'is_active' => true,
            ]
        );
    }
}