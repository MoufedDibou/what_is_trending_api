<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'moffed@gmail.com'],
            [
                'name' => 'AdminMoufed',
                'password' => 'MoufedPass',   // غيّرها فوراً بعد أول دخول
                'locale' => 'ar',
                'is_active' => true,
            ]
        );

        $admin->assignRole('admin');
    }
}