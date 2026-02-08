<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@spabooking.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Customer
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'customer@spabooking.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // Therapist Users
        $therapists = [
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@spabooking.com',
            ],
            [
                'name' => 'Dewi Kusuma',
                'email' => 'dewi@spabooking.com',
            ],
            [
                'name' => 'Rina Wulandari',
                'email' => 'rina@spabooking.com',
            ],
        ];

        foreach ($therapists as $therapist) {
            User::create([
                'name' => $therapist['name'],
                'email' => $therapist['email'],
                'password' => Hash::make('password'),
                'role' => 'therapist',
            ]);
        }
    }
}
