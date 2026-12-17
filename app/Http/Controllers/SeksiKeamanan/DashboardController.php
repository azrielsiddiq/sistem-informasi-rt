<?php

namespace App\Http\Controllers\SeksiKeamanan;

use App\Http\Controllers\Controller;
use App\Models\JadwalRonda;
use App\Models\Kegiatan;
use App\Models\Pengaduan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalJadwalRonda = JadwalRonda::count();
        $totalLaporanKeamanan = Pengaduan::count();
        $totalKegiatan = Kegiatan::count();
        $jadwalTerdekat = JadwalRonda::take(3)->get();

        return view('seksi_keamanan.dashboard', compact(
            'totalJadwalRonda',
            'totalLaporanKeamanan',
            'totalKegiatan',
            'jadwalTerdekat'
        ));
    }
}
