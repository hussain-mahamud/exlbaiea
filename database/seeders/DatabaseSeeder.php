<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            IncomeCategorySeeder::class,
            ExpenseCategorySeeder::class,
            MenuSeeder::class,
            UserSeeder::class,
            BannerSeeder::class,
        ]);
    }
}
