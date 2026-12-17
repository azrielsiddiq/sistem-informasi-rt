<?php

namespace App\Http\Controllers\KetuaRt;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use App\Models\Kegiatan;
use App\Models\Pengaduan;
use App\Models\SuratPengantar;
use App\Models\Warga;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalWarga = Warga::count();
        $totalPengajuan = SuratPengantar::count();
        $suratDiproses = SuratPengantar::where('status', 'Menunggu')->count();
        $totalInformasi = Informasi::count();

        $aktivitasTerbaru = collect()
            ->merge(Informasi::latest()->take(3)->get()->map(fn ($i) => (object) [
                'judul' => 'Informasi: ' . $i->judul,
                'created_at' => $i->created_at,
            ]))
            ->merge(SuratPengantar::latest()->take(3)->get()->map(fn ($s) => (object) [
                'judul' => 'Pengajuan Surat: ' . $s->jenis_surat . ' (' . $s->nama_lengkap . ')',
                'created_at' => $s->created_at,
            ]))
            ->merge(Pengaduan::latest()->take(3)->get()->map(fn ($p) => (object) [
                'judul' => 'Pengaduan: ' . $p->judul,
                'created_at' => $p->created_at,
            ]))
            ->merge(Kegiatan::latest()->take(3)->get()->map(fn ($k) => (object) [
                'judul' => 'Kegiatan: ' . $k->nama_kegiatan,
                'created_at' => $k->created_at,
            ]))
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return view('ketua_rt.dashboard', compact(
            'totalWarga',
            'totalPengajuan',
            'suratDiproses',
            'totalInformasi',
            'aktivitasTerbaru'
        ));
    }
}
