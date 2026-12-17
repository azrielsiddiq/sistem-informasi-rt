<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\JadwalRonda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JadwalRondaController extends Controller
{
    private const HARI_ORDER = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    private function orderedSchedules()
    {
        return JadwalRonda::all()
            ->sortBy(fn (JadwalRonda $item) => array_search($item->hari, self::HARI_ORDER, true) !== false
                ? array_search($item->hari, self::HARI_ORDER, true)
                : 99)
            ->values();
    }

    public function indexWarga(): View
    {
        $jadwals = $this->orderedSchedules();
        $jumlahRegu = $jadwals->pluck('regu')->filter()->unique()->count() ?: $jadwals->count();

        return view('layanan.jadwal-ronda.index', compact('jadwals', 'jumlahRegu'));
    }

    public function indexAdmin(): View
    {
        $jadwals = $this->orderedSchedules();
        $totalJadwal = $jadwals->count();
        $jumlahRegu = $jadwals->pluck('regu')->filter()->unique()->count() ?: $totalJadwal;

        return view('layanan.jadwal-ronda.seksi-keamanan.index', compact(
            'jadwals',
            'totalJadwal',
            'jumlahRegu'
        ));
    }

    public function create(): View
    {
        return view('layanan.jadwal-ronda.seksi-keamanan.tambah');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hari' => ['required', Rule::in(self::HARI_ORDER)],
            'tanggal' => ['nullable', 'date'],
            'regu' => ['nullable', 'string', 'max:50'],
            'wilayah' => ['nullable', 'string', 'max:50'],
            'waktu' => ['nullable', 'string', 'max:50'],
            'anggota' => ['required', 'string', 'max:1000'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        JadwalRonda::create([
            'user_id' => Auth::id(),
            'hari' => $validated['hari'],
            'tanggal' => $validated['tanggal'] ?? null,
            'regu' => $validated['regu'] ?? ('Regu ' . (JadwalRonda::count() + 1)),
            'wilayah' => $validated['wilayah'] ?? 'RT 01',
            'waktu' => $validated['waktu'] ?? '22.00 - 04.00',
            'anggota' => $validated['anggota'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('seksi-keamanan.jadwal-ronda.index')
            ->with('success', 'Jadwal ronda berhasil ditambahkan.');
    }

    public function edit(JadwalRonda $jadwalRonda): View
    {
        return view('layanan.jadwal-ronda.seksi-keamanan.edit', compact('jadwalRonda'));
    }

    public function update(Request $request, JadwalRonda $jadwalRonda): RedirectResponse
    {
        $validated = $request->validate([
            'hari' => ['required', Rule::in(self::HARI_ORDER)],
            'tanggal' => ['nullable', 'date'],
            'regu' => ['nullable', 'string', 'max:50'],
            'wilayah' => ['nullable', 'string', 'max:50'],
            'waktu' => ['nullable', 'string', 'max:50'],
            'anggota' => ['required', 'string', 'max:1000'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $jadwalRonda->update([
            'hari' => $validated['hari'],
            'tanggal' => $validated['tanggal'] ?? $jadwalRonda->tanggal,
            'regu' => $validated['regu'] ?? $jadwalRonda->regu,
            'wilayah' => $validated['wilayah'] ?? $jadwalRonda->wilayah,
            'waktu' => $validated['waktu'] ?? $jadwalRonda->waktu,
            'anggota' => $validated['anggota'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('seksi-keamanan.jadwal-ronda.index')
            ->with('success', 'Jadwal ronda berhasil diperbarui.');
    }

    public function destroy(JadwalRonda $jadwalRonda): RedirectResponse
    {
        $jadwalRonda->delete();

        return redirect()
            ->route('seksi-keamanan.jadwal-ronda.index')
            ->with('success', 'Jadwal ronda berhasil dihapus.');
    }
}
