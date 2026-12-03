<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\Sport;
use Illuminate\Database\Seeder;

class RentalSeeder extends Seeder
{
    public function run(): void
    {
        $sports = [
            ['name' => 'Futsal', 'slug' => 'futsal'],
            ['name' => 'Badminton', 'slug' => 'badminton'],
            ['name' => 'Basket', 'slug' => 'basket'],
            ['name' => 'Padel', 'slug' => 'padel'],
        ];

        foreach ($sports as $s) {
            Sport::updateOrCreate(['slug' => $s['slug']], $s);
        }

        $categories = [
            ['name' => 'Raket & Pemukul', 'slug' => 'raket'],
            ['name' => 'Bola Olahraga', 'slug' => 'bola'],
            ['name' => 'Jersey & Rompi', 'slug' => 'rompi'],
            ['name' => 'Sepatu & Pelindung', 'slug' => 'sepatu'],
        ];

        foreach ($categories as $c) {
            Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        $futsal = Sport::where('slug', 'futsal')->first();
        $badminton = Sport::where('slug', 'badminton')->first();
        $basket = Sport::where('slug', 'basket')->first();
        $padel = Sport::where('slug', 'padel')->first();

        $katRaket = Category::where('slug', 'raket')->first();
        $katBola = Category::where('slug', 'bola')->first();
        $katRompi = Category::where('slug', 'rompi')->first();
        $katSepatu = Category::where('slug', 'sepatu')->first();

        $equipments = [
            [
                'name'        => 'Raket Yonex Astrox Pro',
                'sport_id'    => $badminton->id,
                'category_id' => $katRaket->id,
                'rental_rate' => 35000,
                'unit_type'   => 'jam',
                'stock'       => 12,
                'image_url'   => 'https://images.unsplash.com/photo-1626721105368-a69248e93b32?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name'        => 'Bola Futsal Specs Illuminare',
                'sport_id'    => $futsal->id,
                'category_id' => $katBola->id,
                'rental_rate' => 25000,
                'unit_type'   => 'jam',
                'stock'       => 15,
                'image_url'   => 'https://images.unsplash.com/photo-1587384474964-3a06ce1ce699?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name'        => 'Paket 12 Rompi Tim Latihan',
                'sport_id'    => $futsal->id,
                'category_id' => $katRompi->id,
                'rental_rate' => 30000,
                'unit_type'   => 'sesi',
                'stock'       => 8,
                'image_url'   => 'https://images.unsplash.com/photo-1698963715947-8f7d11fc58e8?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name'        => 'Bola Basket Molten BG4500',
                'sport_id'    => $basket->id,
                'category_id' => $katBola->id,
                'rental_rate' => 30000,
                'unit_type'   => 'jam',
                'stock'       => 10,
                'image_url'   => 'https://images.unsplash.com/photo-1542652694-40abf526446e?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name'        => 'Raket Padel Bullpadel Vertex',
                'sport_id'    => $padel->id,
                'category_id' => $katRaket->id,
                'rental_rate' => 60000,
                'unit_type'   => 'jam',
                'stock'       => 6,
                'image_url'   => 'https://images.unsplash.com/photo-1657704358775-ed705c7388d2?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'name'        => 'Sepatu Futsal Ortuseight Jogosala',
                'sport_id'    => $futsal->id,
                'category_id' => $katSepatu->id,
                'rental_rate' => 40000,
                'unit_type'   => 'sesi',
                'stock'       => 9,
                'image_url'   => 'https://images.unsplash.com/photo-1711071996114-57e07a00f92b?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        foreach ($equipments as $eq) {
            Equipment::updateOrCreate(['name' => $eq['name']], $eq);
        }

        if (Rental::count() === 0) {
            $raket = Equipment::where('name', 'Raket Yonex Astrox Pro')->first();
            if ($raket) {
                $rental = Rental::create([
                    'renter_name'    => 'Budi Santoso',
                    'renter_phone'   => '081234567801',
                    'start_time'     => now(),
                    'duration_hours' => 2,
                    'total_amount'   => $raket->rental_rate * 2 * 2,
                    'status'         => 'ACTIVE',
                ]);

                $rental->items()->create([
                    'equipment_id'  => $raket->id,
                    'quantity'      => 2,
                    'rate_per_hour' => $raket->rental_rate,
                    'subtotal'      => $raket->rental_rate * 2 * 2,
                ]);
            }
        }
    }
}
