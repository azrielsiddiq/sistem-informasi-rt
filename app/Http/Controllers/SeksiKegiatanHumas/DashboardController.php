<?php

namespace App\Http\Controllers\SeksiKegiatanHumas;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use App\Models\Kegiatan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalKegiatan = Kegiatan::count();
        $kegiatanMendatang = Kegiatan::whereDate('tanggal', '>=', today())->count();
        $totalInformasi = Informasi::count();
        $kegiatanTerbaru = Kegiatan::orderByDesc('tanggal')->take(5)->get();

        return view('seksi_kegiatan_humas.dashboard', compact(
            'totalKegiatan',
            'kegiatanMendatang',
            'totalInformasi',
            'kegiatanTerbaru'
        ));
    }
}
