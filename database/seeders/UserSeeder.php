<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserOtp;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin =  User::create([
            'name'              => 'Admin',
            'phone_number'      => '082343269591',
            'email'             => 'admin@alfaitech.id',
            'email_verified_at' => now(),
            'status'            => true,
            'password'          => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',   // password
        ]);

        UserOtp::create([
            'user_id' => $admin->id,
            'otp'     => Hash::make(4444),
        ]);

        $admin->assignRole('Admin');

        $member =  User::create([
            'name'              => 'Member',
            'phone_number'      => '082343269593',
            'email'             => 'member@alfaitech.id',
            'email_verified_at' => now(),
            'status'            => true,
            'password'          => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',   // password
        ]);

        UserOtp::create([
            'user_id' => $member->id,
            'otp'     => Hash::make(4444),
        ]);

        $member->assignRole('Member');

        $member =  User::create([
            'name'              => 'Billing',
            'phone_number'      => '082343269594',
            'email'             => 'billing@alfaitech.id',
            'email_verified_at' => now(),
            'status'            => true,
            'password'          => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',   // password
        ]);

        UserOtp::create([
            'user_id' => $member->id,
            'otp'     => Hash::make(4444),
        ]);

        $member->assignRole('Billing');
    }
}
