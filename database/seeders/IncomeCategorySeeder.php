<?php

namespace Database\Seeders;

use App\Models\IncomeCategory;
use Illuminate\Database\Seeder;

class IncomeCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Membership Fee',
            'Donation',
            'Event Income',
            'Seminar Fee',
            'Sponsorship',
            'Other',
        ];

        foreach ($categories as $name) {
            IncomeCategory::firstOrCreate(['name' => $name], ['is_active' => true]);
        }
    }
}
