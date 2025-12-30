<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\Pesanan;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Statistik utama
        $totalProyek = Proyek::count();
        $totalSupplier = Supplier::count();
        $totalRAB = Pesanan::count();

        // Total anggaran RAB (real dari pesanan)
        $totalAnggaranRAB = Pesanan::sum('total_harga');

        // Total anggaran proyek
        $totalAnggaranProyek = Proyek::sum('anggaran_proyek');

        // RAB per proyek (untuk grafik)
        $rabPerProyek = Proyek::withSum('pesanans as total_rab', 'total_harga')
            ->get()
            ->map(function ($p) {
                return [
                    'nama_proyek' => $p->nama_proyek,
                    'total_rab' => $p->total_rab ?? 0,
                ];
            });

        return response()->json([
            'summary' => [
                'total_proyek' => $totalProyek,
                'total_supplier' => $totalSupplier,
                'total_rab' => $totalRAB,
                'total_anggaran_rab' => $totalAnggaranRAB,
                'total_anggaran_proyek' => $totalAnggaranProyek,
            ],
            'chart' => [
                'rab_per_proyek' => $rabPerProyek,
            ]
        ]);
    }
}
