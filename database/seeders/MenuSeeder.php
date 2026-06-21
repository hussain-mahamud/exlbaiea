<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing menus to avoid duplicates
        Menu::query()->delete();

        // Top-level menus
        $home = Menu::create([
            'label'      => 'Home',
            'url'        => '/',
            'parent_id'  => null,
            'sort_order' => 1,
            'is_active'  => true,
            'open_new_tab' => false,
        ]);

        $about = Menu::create([
            'label'      => 'About Us',
            'url'        => '/about',
            'parent_id'  => null,
            'sort_order' => 2,
            'is_active'  => true,
            'open_new_tab' => false,
        ]);

        // About Us children
        $aboutChildren = [
            ['label' => 'History',           'url' => '/about#history',   'sort_order' => 1],
            ['label' => 'Mission & Vision',  'url' => '/about#mission',   'sort_order' => 2],
            ['label' => 'President Message', 'url' => '/about#president', 'sort_order' => 3],
            ['label' => 'Secretary Message', 'url' => '/about#secretary', 'sort_order' => 4],
        ];

        foreach ($aboutChildren as $child) {
            Menu::create([
                'label'        => $child['label'],
                'url'          => $child['url'],
                'parent_id'    => $about->id,
                'sort_order'   => $child['sort_order'],
                'is_active'    => true,
                'open_new_tab' => false,
            ]);
        }

        // Remaining top-level menus
        $topLevel = [
            ['label' => 'Events',             'url' => '/events',   'sort_order' => 3],
            ['label' => 'Seminars',           'url' => '/seminars', 'sort_order' => 4],
            ['label' => 'Notices',            'url' => '/notices',  'sort_order' => 5],
            ['label' => 'Gallery',            'url' => '/gallery',  'sort_order' => 6],
            ['label' => 'Rules & Regulations','url' => '/rules',    'sort_order' => 7],
            ['label' => 'Schedule',           'url' => '/schedule', 'sort_order' => 8],
            ['label' => 'Contact',            'url' => '/contact',  'sort_order' => 9],
        ];

        foreach ($topLevel as $item) {
            Menu::create([
                'label'        => $item['label'],
                'url'          => $item['url'],
                'parent_id'    => null,
                'sort_order'   => $item['sort_order'],
                'is_active'    => true,
                'open_new_tab' => false,
            ]);
        }
    }
}
