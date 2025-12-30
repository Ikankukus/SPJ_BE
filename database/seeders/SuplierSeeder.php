<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuplierSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];

        for ($i = 1; $i <= 20; $i++) {
            $data[] = [
                'nama_supplier' => "Supplier {$i}",
                'nama_pemilik' => "Pemilik {$i}",
                'email_supplier' => "supplier{$i}@mail.com",
                'no_hp_supplier' => '08' . rand(1111111111, 9999999999),
                'alamat_supplier' => "Jl. Supplier No. {$i}, Indonesia",
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('suppliers')->insert($data);
    }
}
