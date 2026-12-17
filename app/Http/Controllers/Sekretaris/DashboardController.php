<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use App\Models\Kegiatan;
use App\Models\SuratPengantar;
use App\Models\Warga;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $suratMasuk = SuratPengantar::count();
        $suratKeluar = SuratPengantar::where('status', 'Disetujui')->count();
        $arsipDokumen = Warga::count() + Informasi::count();
        $agendaKegiatan = Kegiatan::count();
        $agendaTerbaru = Kegiatan::orderByDesc('tanggal')->take(5)->get();

        return view('sekretaris.dashboard', compact(
            'suratMasuk',
            'suratKeluar',
            'arsipDokumen',
            'agendaKegiatan',
            'agendaTerbaru'
        ));
    }
}
