<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        $dataLapangan = [
            [
                'nama_lapangan'  => 'Court Alpha Futsal',
                'jenis_lapangan' => 'Rumput Sintetis FIFA',
                'harga_per_jam'  => 150000,
                'status'         => 'Tersedia',
            ],
            [
                'nama_lapangan'  => 'Court Bravo Badminton 1',
                'jenis_lapangan' => 'Karpet Vinyl BWF',
                'harga_per_jam'  => 75000,
                'status'         => 'Tersedia',
            ],
            [
                'nama_lapangan'  => 'Court Charlie Basket Indoor',
                'jenis_lapangan' => 'Parquet Maple Wood',
                'harga_per_jam'  => 200000,
                'status'         => 'Tersedia',
            ],
            [
                'nama_lapangan'  => 'Court Delta Padel Arena',
                'jenis_lapangan' => 'Turf Pro Blue',
                'harga_per_jam'  => 250000,
                'status'         => 'Maintenance',
            ],
        ];

        foreach ($dataLapangan as $item) {
            Lapangan::updateOrCreate(
                ['nama_lapangan' => $item['nama_lapangan']],
                $item
            );
        }
    }
}
