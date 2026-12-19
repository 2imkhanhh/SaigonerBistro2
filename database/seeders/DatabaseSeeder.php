<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@saigonerbistro.dk'],
            [
                'name' => 'Saigoner Admin',
                'password' => Hash::make('Admin@123456'),
            ]
        );

        $this->call([
            SiteSettingSeeder::class,
            OpeningHourSeeder::class,
            MenuCategorySeeder::class,
            MenuSeeder::class,
            GallerySeeder::class,
            ReviewSeeder::class,
            PageBlockSeeder::class,
        ]);
    }
}
