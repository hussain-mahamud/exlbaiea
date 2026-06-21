<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::updateOrCreate(
            ['email' => 'admin@exlbaiea.org'],
            [
                'name'              => 'Super Admin',
                'password'          => Hash::make('password'),
                'role'              => User::SUPER_ADMIN,
                'status'            => User::ACTIVE,
                'email_verified_at' => now(),
            ]
        );

        // President
        User::updateOrCreate(
            ['email' => 'president@exlbaiea.org'],
            [
                'name'              => 'Society President',
                'password'          => Hash::make('password'),
                'role'              => User::PRESIDENT,
                'status'            => User::ACTIVE,
                'email_verified_at' => now(),
            ]
        );

        // Secretary
        User::updateOrCreate(
            ['email' => 'secretary@exlbaiea.org'],
            [
                'name'              => 'Society Secretary',
                'password'          => Hash::make('password'),
                'role'              => User::SECRETARY,
                'status'            => User::ACTIVE,
                'email_verified_at' => now(),
            ]
        );

        // Test Member
        $memberUser = User::updateOrCreate(
            ['email' => 'member@exlbaiea.org'],
            [
                'name'              => 'John Doe',
                'password'          => Hash::make('password'),
                'role'              => User::MEMBER,
                'status'            => User::ACTIVE,
                'email_verified_at' => now(),
            ]
        );

        // Create Member profile for the test member
        Member::updateOrCreate(
            ['user_id' => $memberUser->id],
            [
                'phone'               => '+880-1900-000001',
                'date_of_birth'       => '1985-06-15',
                'address'             => '45 Gulshan Avenue',
                'city'                => 'Dhaka',
                'country'             => 'Bangladesh',
                'profession'          => 'Bird Breeder',
                'membership_type'     => 'general',
                'bird_animal_interest'=> 'Parrots, Macaws, Cockatoos',
                'experience'          => '10 years of experience breeding exotic parrots.',
                'notes'               => 'Founding member of the society.',
                'membership_number'   => 'MEM-0001',
                'membership_date'     => now()->toDateString(),
                'expiry_date'         => now()->addYear()->toDateString(),
            ]
        );
    }
}
