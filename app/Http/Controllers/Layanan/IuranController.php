<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\Iuran;
use App\Models\Warga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IuranController extends Controller
{
    public function index(Request $request): View
    {
        $bulan = (string) $request->query('bulan', '');
        $tahun = (string) $request->query('tahun', '');

        $iurans = Iuran::query()
            ->when($bulan !== '' && $bulan !== 'Semua Bulan', fn ($q) => $q->where('bulan', $bulan))
            ->when($tahun !== '', fn ($q) => $q->where('tahun', (int) $tahun))
            ->orderByDesc('tahun')
            ->orderByDesc('bulan_angka')
            ->orderByDesc('id')
            ->get();

        $latestIuran = Iuran::orderByDesc('tahun')
            ->orderByDesc('bulan_angka')
            ->orderByDesc('id')
            ->first();

        $totalDanaTerkumpul = $latestIuran?->total_dana ?? 0;
        $periodeTerbaru = $latestIuran ? ($latestIuran->bulan . ' ' . $latestIuran->tahun) : '-';
        $iuranPerBulan = $latestIuran?->nominal_per_kk ?? 25000;

        $jumlahKk = Warga::where('status_keluarga', 'Kepala Keluarga')->count();
        if ($jumlahKk === 0) {
            $jumlahKk = Warga::distinct('no_kk')->count('no_kk');
        }

        $tahunOptions = Iuran::select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->merge([2026, 2025, 2024])
            ->unique()
            ->sortDesc()
            ->values();

        return view('layanan.iuran.index', compact(
            'iurans',
            'totalDanaTerkumpul',
            'periodeTerbaru',
            'iuranPerBulan',
            'jumlahKk',
            'bulan',
            'tahun',
            'tahunOptions'
        ));
    }

    public function create(): View
    {
        return view('layanan.iuran.tambah');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bulan' => ['required', Rule::in(array_keys(Iuran::BULAN_MAP))],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2100'],
            'total_dana' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        Iuran::create([
            'user_id' => Auth::id(),
            'bulan' => $validated['bulan'],
            'bulan_angka' => Iuran::bulanToAngka($validated['bulan']),
            'tahun' => $validated['tahun'],
            'total_dana' => $validated['total_dana'],
            'nominal_per_kk' => 25000,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('layanan.iuran.index')
            ->with('success', 'Data iuran berhasil ditambahkan.');
    }

    public function edit(Iuran $iuran): View
    {
        return view('layanan.iuran.edit', compact('iuran'));
    }

    public function update(Request $request, Iuran $iuran): RedirectResponse
    {
        $validated = $request->validate([
            'bulan' => ['required', Rule::in(array_keys(Iuran::BULAN_MAP))],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2100'],
            'total_dana' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $iuran->update([
            'bulan' => $validated['bulan'],
            'bulan_angka' => Iuran::bulanToAngka($validated['bulan']),
            'tahun' => $validated['tahun'],
            'total_dana' => $validated['total_dana'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('layanan.iuran.index')
            ->with('success', 'Data iuran berhasil diperbarui.');
    }

    public function destroy(Iuran $iuran): RedirectResponse
    {
        $iuran->delete();

        return redirect()
            ->route('layanan.iuran.index')
            ->with('success', 'Data iuran berhasil dihapus.');
    }
}
