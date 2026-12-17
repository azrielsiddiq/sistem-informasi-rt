<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Iuran;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $latestIuran = Iuran::orderByDesc('tahun')
            ->orderByDesc('bulan_angka')
            ->orderByDesc('id')
            ->first();

        $totalDanaTerkumpul = $latestIuran?->total_dana ?? 0;
        $periodeTerbaru = $latestIuran ? ($latestIuran->bulan . ' ' . $latestIuran->tahun) : '-';
        $iuranPerBulan = $latestIuran?->nominal_per_kk ?? 25000;

        return view('bendahara.dashboard', compact(
            'totalDanaTerkumpul',
            'periodeTerbaru',
            'iuranPerBulan'
        ));
    }
}
