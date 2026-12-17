<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\Iuran;
use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function indexWarga(Request $request): View
    {
        $bulan = (string) $request->query('bulan', '');
        $tahun = (string) $request->query('tahun', '');

        $bulanAngka = $bulan !== '' && $bulan !== 'Semua Bulan'
            ? (Iuran::BULAN_MAP[$bulan] ?? null)
            : null;

        $kegiatans = Kegiatan::query()
            ->when($bulanAngka !== null, fn ($q) => $q->whereMonth('tanggal', $bulanAngka))
            ->when($tahun !== '', fn ($q) => $q->whereYear('tanggal', (int) $tahun))
            ->orderByDesc('tanggal')
            ->get();

        $tahunOptions = Kegiatan::all()
            ->map(fn (Kegiatan $k) => $k->tanggal?->year)
            ->filter()
            ->merge([2026, 2025, 2024])
            ->unique()
            ->sortDesc()
            ->values();

        return view('layanan.kegiatan-warga.index', compact(
            'kegiatans',
            'bulan',
            'tahun',
            'tahunOptions'
        ));
    }

    public function indexAdmin(): View
    {
        $kegiatans = Kegiatan::orderByDesc('tanggal')->get();
        $totalKegiatan = $kegiatans->count();
        $kegiatanMendatang = $kegiatans->filter(fn (Kegiatan $k) => $k->is_mendatang)->count();

        return view('layanan.kegiatan-warga.seksi-keamanan.index', compact(
            'kegiatans',
            'totalKegiatan',
            'kegiatanMendatang'
        ));
    }

    public function create(): View
    {
        return view('layanan.kegiatan-warga.seksi-keamanan.tambah');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'string', 'max:20'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('kegiatan', 'public');
        }

        Kegiatan::create([
            'user_id' => Auth::id(),
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'tanggal' => $validated['tanggal'],
            'waktu' => $validated['waktu'],
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
        ]);

        return redirect()
            ->route('seksi-keamanan.kegiatan.index')
            ->with('success', 'Kegiatan warga berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan): View
    {
        return view('layanan.kegiatan-warga.seksi-keamanan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'string', 'max:20'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($kegiatan->foto) {
                Storage::disk('public')->delete($kegiatan->foto);
            }
            $kegiatan->foto = $request->file('foto')->store('kegiatan', 'public');
        }

        $kegiatan->update([
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'tanggal' => $validated['tanggal'],
            'waktu' => $validated['waktu'],
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $kegiatan->foto,
        ]);

        return redirect()
            ->route('seksi-keamanan.kegiatan.index')
            ->with('success', 'Kegiatan warga berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        if ($kegiatan->foto) {
            Storage::disk('public')->delete($kegiatan->foto);
        }

        $kegiatan->delete();

        return redirect()
            ->route('seksi-keamanan.kegiatan.index')
            ->with('success', 'Kegiatan warga berhasil dihapus.');
    }
}
