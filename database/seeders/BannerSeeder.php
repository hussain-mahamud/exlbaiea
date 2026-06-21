<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::firstOrCreate(
            ['title' => 'Welcome to EXLBAIEA'],
            [
                'subtitle'    => 'Your Premier Society for Exotic Birds and Animals',
                'image'       => 'banners/default-banner.jpg',
                'button_text' => 'Join Society',
                'button_url'  => '/register',
                'sort_order'  => 1,
                'is_active'   => true,
            ]
        );
    }
}
