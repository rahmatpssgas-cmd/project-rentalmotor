<?php

namespace Database\Seeders;

use App\Models\Motor;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    /**
     * Seed the rental fleet with popular motorcycles in Indonesia.
     */
    public function run(): void
    {
        $motors = [
            [
                'nama_motor' => 'Honda Vario 125',
                'merk' => 'Honda',
                'plat_nomor' => 'B 1234 VRA',
                'transmisi' => 'Matic',
                'cc' => 125,
                'harga_per_hari' => 75000,
                'foto' => 'images/motors/honda-vario.jpg',
                'deskripsi' => 'Skutik andalan untuk mobilitas harian di kota. Irit bahan bakar, bagasi luas, dan sudah dilengkapi dua helm serta jas hujan.',
                'status' => Motor::STATUS_TERSEDIA,
            ],
            [
                'nama_motor' => 'Yamaha NMAX 155',
                'merk' => 'Yamaha',
                'plat_nomor' => 'B 5678 NMX',
                'transmisi' => 'Matic',
                'cc' => 155,
                'harga_per_hari' => 110000,
                'foto' => 'images/motors/yamaha-nmax.jpg',
                'deskripsi' => 'Nyaman dan bertenaga untuk perjalanan jauh. Dilengkapi ABS, power socket, dan ruang bagasi yang lega.',
                'status' => Motor::STATUS_TERSEDIA,
            ],
            [
                'nama_motor' => 'Honda PCX 160',
                'merk' => 'Honda',
                'plat_nomor' => 'B 9012 PCX',
                'transmisi' => 'Matic',
                'cc' => 160,
                'harga_per_hari' => 115000,
                'foto' => 'images/motors/honda-pcx.jpg',
                'deskripsi' => 'Skutik premium dengan posisi berkendara santai. Cocok untuk perjalanan bisnis maupun liburan bersama pasangan.',
                'status' => Motor::STATUS_TERSEDIA,
            ],
            [
                'nama_motor' => 'Honda Beat',
                'merk' => 'Honda',
                'plat_nomor' => 'B 3456 BEA',
                'transmisi' => 'Matic',
                'cc' => 110,
                'harga_per_hari' => 65000,
                'foto' => 'images/motors/honda-beat.jpg',
                'deskripsi' => 'Pilihan paling ekonomis untuk dalam kota. Ringan, lincah, dan sangat mudah digunakan untuk pengendara pemula.',
                'status' => Motor::STATUS_TERSEDIA,
            ],
            [
                'nama_motor' => 'Yamaha Aerox 155',
                'merk' => 'Yamaha',
                'plat_nomor' => 'B 7890 AER',
                'transmisi' => 'Matic',
                'cc' => 155,
                'harga_per_hari' => 105000,
                'foto' => 'images/motors/yamaha-aerox.jpg',
                'deskripsi' => 'Desain sporty dengan performa responsif. Pilihan tepat untuk Anda yang ingin tampil beda selama perjalanan.',
                'status' => Motor::STATUS_TERSEDIA,
            ],
            [
                'nama_motor' => 'Honda Scoopy',
                'merk' => 'Honda',
                'plat_nomor' => 'B 2345 SCO',
                'transmisi' => 'Matic',
                'cc' => 110,
                'harga_per_hari' => 70000,
                'foto' => 'images/motors/honda-scoopy.jpg',
                'deskripsi' => 'Skutik bergaya retro yang fotogenik. Nyaman dipakai untuk city tour dan berburu kuliner bersama teman.',
                'status' => Motor::STATUS_TERSEDIA,
            ],
            [
                'nama_motor' => 'Yamaha Jupiter Z1',
                'merk' => 'Yamaha',
                'plat_nomor' => 'B 6789 JUP',
                'transmisi' => 'Manual',
                'cc' => 115,
                'harga_per_hari' => 60000,
                'foto' => 'images/motors/yamaha-jupiter.jpg',
                'deskripsi' => 'Motor bebek tangguh dengan konsumsi bahan bakar hemat. Stabil untuk perjalanan jauh maupun angkut barang ringan.',
                'status' => Motor::STATUS_TERSEDIA,
            ],
            [
                'nama_motor' => 'Honda Revo Fit',
                'merk' => 'Honda',
                'plat_nomor' => 'B 4321 REV',
                'transmisi' => 'Manual',
                'cc' => 110,
                'harga_per_hari' => 55000,
                'foto' => 'images/motors/honda-revo.jpg',
                'deskripsi' => 'Motor bebek irit dan ringan untuk mobilitas harian. Perawatan mudah dan nyaman digunakan di jalan perkotaan.',
                'status' => Motor::STATUS_TERSEDIA,
            ],
        ];

        foreach ($motors as $motor) {
            Motor::updateOrCreate(
                ['plat_nomor' => $motor['plat_nomor']],
                $motor,
            );
        }
    }
}
