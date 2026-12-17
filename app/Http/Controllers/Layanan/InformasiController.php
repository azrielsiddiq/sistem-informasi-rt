<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InformasiController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $informasis = Informasi::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('isi', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('layanan.informasi.index', compact('informasis', 'search'));
    }

    public function create(): View
    {
        return view('layanan.informasi.tambah');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori' => ['required', 'string', 'max:50'],
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['nullable', 'string', 'max:20'],
            'isi' => ['required', 'string'],
            'hari_tanggal_kegiatan' => ['nullable', 'string', 'max:255'],
            'waktu_kegiatan' => ['nullable', 'string', 'max:255'],
            'tempat_kegiatan' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['user_id'] = Auth::id();

        Informasi::create($validated);

        return redirect()
            ->route('layanan.informasi.index')
            ->with('success', 'Informasi berhasil diterbitkan.');
    }

    public function show(Informasi $informasi): View
    {
        $informasi->load('user');

        return view('layanan.informasi.detail', compact('informasi'));
    }

    public function edit(Informasi $informasi): View
    {
        return view('layanan.informasi.edit', compact('informasi'));
    }

    public function update(Request $request, Informasi $informasi): RedirectResponse
    {
        $validated = $request->validate([
            'kategori' => ['required', 'string', 'max:50'],
            'judul' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['nullable', 'string', 'max:20'],
            'isi' => ['required', 'string'],
            'hari_tanggal_kegiatan' => ['nullable', 'string', 'max:255'],
            'waktu_kegiatan' => ['nullable', 'string', 'max:255'],
            'tempat_kegiatan' => ['nullable', 'string', 'max:255'],
        ]);

        $informasi->update($validated);

        return redirect()
            ->route('layanan.informasi.index')
            ->with('success', 'Informasi berhasil diperbarui.');
    }

    public function destroy(Informasi $informasi): RedirectResponse
    {
        $informasi->delete();

        return redirect()
            ->route('layanan.informasi.index')
            ->with('success', 'Informasi berhasil dihapus.');
    }
}
