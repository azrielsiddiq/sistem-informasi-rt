<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function indexWarga(): View
    {
        return view('layanan.pengaduan.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'lokasi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'lokasi' => $validated['lokasi'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
            'status' => 'Baru',
        ]);

        return redirect()
            ->route('layanan.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim dan akan segera ditindaklanjuti.');
    }

    public function indexAdmin(): View
    {
        $pengaduans = Pengaduan::with('user')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $totalPengaduan = $pengaduans->count();
        $pengaduanBaru = $pengaduans->where('status', 'Baru')->count();

        return view('layanan.pengaduan.seksi-keamanan.index', compact(
            'pengaduans',
            'totalPengaduan',
            'pengaduanBaru'
        ));
    }

    public function showAdmin(Pengaduan $pengaduan): View
    {
        $pengaduan->load('user');

        return view('layanan.pengaduan.seksi-keamanan.detail', compact('pengaduan'));
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Baru', 'Diproses', 'Selesai'])],
            'tanggapan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
            'tanggapan' => $validated['tanggapan'] ?? $pengaduan->tanggapan,
        ]);

        return redirect()
            ->route('seksi-keamanan.pengaduan.index')
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
