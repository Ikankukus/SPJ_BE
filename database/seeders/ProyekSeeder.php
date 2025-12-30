<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProyekSeeder extends Seeder
{
    public function run(): void
    {
        $jenisProyek = [
            'Pembangunan Gedung',
            'Jalan & Infrastruktur',
            'Drainase',
            'Jembatan'
        ];

        $lokasi = [
            'Desa Wates, RT 001 RW 001',
            'Desa Wates, RT 001 RW 002',
            'Desa Wates, RT 001 RW 003',
            'Desa Wates, RT 001 RW 004',
            'Desa Wates, RT 002 RW 001',
            'Desa Wates, RT 002 RW 002',
            'Desa Wates, RT 002 RW 003',
            'Desa Wates, RT 002 RW 004',
            'Desa Wates, RT 003 RW 001',
            'Desa Wates, RT 003 RW 002',
            'Desa Wates, RT 003 RW 003',
            'Desa Wates, RT 003 RW 004',
            'Desa Wates, RT 004 RW 001',
            'Desa Wates, RT 004 RW 002',
            'Desa Wates, RT 004 RW 003',
            'Desa Wates, RT 004 RW 004'
        ];

        $pelaksana = [
            'Abidin M',
            'Sanjaya Abdul',
            'Soejidman Ansori',
            'Mansur Adi W',
            'M Ilham'
        ];

        $data = [];

        foreach ([2022, 2023, 2024, 2025] as $year) {
            for ($i = 1; $i <= 10; $i++) {

                // ✅ AMBIL STRING DULU
                $jenis = $jenisProyek[array_rand($jenisProyek)];
                $lok = $lokasi[array_rand($lokasi)];
                $pel = $pelaksana[array_rand($pelaksana)];

                $tglMulai = Carbon::create($year, rand(1, 6), rand(1, 28));
                $tglSelesai = (clone $tglMulai)->addMonths(rand(3, 8));

                $data[] = [
                    'jenis_proyek' => $jenis,
                    'nama_proyek' => "Proyek {$jenis} {$lok}",
                    'lokasi_proyek' => $lok,
                    'pelaksana_proyek' => $pel,
                    'anggaran_proyek' => rand(500_000_000, 2_000_000_000),
                    'tgl_mulai_proyek' => $tglMulai,
                    'tgl_selesai_proyek' => $tglSelesai,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('proyeks')->insert($data);
    }
}
