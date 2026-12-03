<?php

namespace Database\Seeders;

use App\Models\Coach;
use Illuminate\Database\Seeder;

class CoachSeeder extends Seeder
{
    public function run(): void
    {
        $coaches = [
            [
                'name'    => 'Coach Hendra Pratama',
                'sport'   => 'Futsal',
                'license' => 'AFC-FUT-2024',
                'exp'     => 6,
                'rate'    => 150000,
                'avatar'  => 'https://images.unsplash.com/photo-1517927033932-b3d18e61fb3a?auto=format&fit=crop&w=400&q=80',
                'bio'     => 'Pelatih taktik dan fisik futsal berlisensi AFC Level 1.',
                'status'  => 'Aktif',
            ],
            [
                'name'    => 'Coach Susi Wulandari',
                'sport'   => 'Badminton',
                'license' => 'PBSI-NAT-882',
                'exp'     => 8,
                'rate'    => 175000,
                'avatar'  => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=400&q=80',
                'bio'     => 'Spesialis footwork dan teknik netting tunggal/ganda.',
                'status'  => 'Aktif',
            ],
            [
                'name'    => 'Coach Kevin Wijaya',
                'sport'   => 'Basket',
                'license' => 'PERBASI-B-410',
                'exp'     => 5,
                'rate'    => 160000,
                'avatar'  => 'https://images.unsplash.com/photo-1554865587-cc3c9088b02f?auto=format&fit=crop&w=400&q=80',
                'bio'     => 'Pelatih shooting mechanics dan defense tim kompetitif.',
                'status'  => 'Aktif',
            ],
            [
                'name'    => 'Coach Mateo Alvarez',
                'sport'   => 'Padel',
                'license' => 'FIP-PRO-091',
                'exp'     => 4,
                'rate'    => 250000,
                'avatar'  => 'https://images.unsplash.com/photo-1743456110628-6508997cf730?auto=format&fit=crop&w=400&q=80',
                'bio'     => 'Instruktur padel untuk level pemula hingga intermediate.',
                'status'  => 'Non-Aktif',
            ],
        ];

        foreach ($coaches as $coach) {
            Coach::updateOrCreate(
                ['license' => $coach['license']],
                $coach
            );
        }
    }
}
