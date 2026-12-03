<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@court90.com'],
            [
                'name'     => 'Admin Court 90',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@court90.com'],
            [
                'name'     => 'Staff Court 90',
                'password' => Hash::make('password123'),
                'role'     => 'staff',
            ]
        );

        $this->call([
            PelangganSeeder::class,
            LapanganSeeder::class,
            RentalSeeder::class,
            CoachSeeder::class,
        ]);
    }
}
