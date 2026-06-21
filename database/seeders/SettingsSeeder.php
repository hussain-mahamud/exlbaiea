<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name'          => 'Exotic Birds and Animal Import Export Society',
            'site_short_name'    => 'EXLBAIEA',
            'site_tagline'       => 'Promoting Ethical Trade & Conservation',
            'contact_address'    => '123 Bird Street, Dhaka, Bangladesh',
            'contact_phone'      => '+880-1234-567890',
            'contact_email'      => 'info@exlbaiea.org',
            'contact_whatsapp'   => '+880-1234-567890',
            'social_facebook'    => '',
            'social_twitter'     => '',
            'social_youtube'     => '',
            'about_history'      => 'Founded in 2000, EXLBAIEA has been at the forefront of promoting ethical bird and animal trade while supporting conservation efforts across the region.',
            'about_mission'      => 'To promote ethical and legal trade of exotic birds and animals while supporting wildlife conservation.',
            'about_vision'       => 'A world where exotic bird and animal trade coexists harmoniously with conservation.',
            'about_objectives'   => "Facilitate legal trade\nSupport conservation\nEducate members\nAdvocate for animal welfare",
            'president_name'        => 'Dr. Ahmed Rahman',
            'president_designation' => 'President, EXLBAIEA',
            'president_photo'       => '',
            'president_message'     => 'On behalf of EXLBAIEA, I welcome all members and enthusiasts. Our society stands committed to promoting ethical practices in the import and export of exotic birds and animals while ensuring their welfare and conservation.',
            'secretary_name'        => 'Mrs. Fatima Begum',
            'secretary_designation' => 'Secretary General, EXLBAIEA',
            'secretary_photo'       => '',
            'secretary_message'     => 'As Secretary General, I am proud to serve a society that champions both ethical trade and animal welfare. Together we can build a sustainable future for exotic wildlife.',
        ];

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
