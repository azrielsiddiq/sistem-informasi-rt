<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function direktori(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $umkms = Umkm::with('produks')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_usaha', 'like', "%{$search}%")
                        ->orWhere('nama_pemilik', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhereHas('produks', function ($pq) use ($search) {
                            $pq->where('nama_produk', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('nama_usaha')
            ->get();

        return view('layanan.direktori-umkm.index', compact('umkms', 'search'));
    }

    public function usahaSaya(): View
    {
        $umkm = Umkm::with('produks')
            ->where('user_id', Auth::id())
            ->first();

        return view('layanan.usaha.pelaku-umkm.index', compact('umkm'));
    }

    public function create(): View|RedirectResponse
    {
        $existing = Umkm::where('user_id', Auth::id())->first();
        if ($existing) {
            return redirect()->route('pelaku-umkm.usaha.edit');
        }

        return view('layanan.usaha.pelaku-umkm.tambah');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:255'],
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:50'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'lokasi_maps' => ['nullable', 'string', 'max:500'],
            'jam_buka' => ['nullable', 'string', 'max:10'],
            'jam_tutup' => ['nullable', 'string', 'max:10'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'nama_produk' => ['nullable', 'string', 'max:255'],
            'harga' => ['nullable', 'integer', 'min:0'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('umkm', 'public');
        }

        DB::transaction(function () use ($validated, $fotoPath) {
            $umkm = Umkm::updateOrCreate(
                ['user_id' => Auth::id()],
                [
                    'nama_usaha' => $validated['nama_usaha'],
                    'nama_pemilik' => $validated['nama_pemilik'],
                    'kategori' => $validated['kategori'],
                    'whatsapp' => $validated['whatsapp'],
                    'alamat' => $validated['alamat'],
                    'lokasi_maps' => $validated['lokasi_maps'] ?? null,
                    'jam_buka' => $validated['jam_buka'] ?? null,
                    'jam_tutup' => $validated['jam_tutup'] ?? null,
                    'foto' => $fotoPath,
                    'deskripsi' => $validated['deskripsi'] ?? null,
                ]
            );

            if (! empty($validated['nama_produk']) && isset($validated['harga'])) {
                $umkm->produks()->create([
                    'nama_produk' => $validated['nama_produk'],
                    'kategori_produk' => $validated['kategori'],
                    'harga' => $validated['harga'],
                ]);
            }
        });

        return redirect()
            ->route('pelaku-umkm.usaha.index')
            ->with('success', 'Data usaha berhasil disimpan.');
    }

    public function edit(): View|RedirectResponse
    {
        $umkm = Umkm::with('produks')
            ->where('user_id', Auth::id())
            ->first();

        if (! $umkm) {
            return redirect()->route('pelaku-umkm.usaha.tambah');
        }

        return view('layanan.usaha.pelaku-umkm.edit', compact('umkm'));
    }

    public function update(Request $request): RedirectResponse
    {
        $umkm = Umkm::with('produks')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:255'],
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:50'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'lokasi_maps' => ['nullable', 'string', 'max:500'],
            'jam_buka' => ['nullable', 'string', 'max:10'],
            'jam_tutup' => ['nullable', 'string', 'max:10'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'produks' => ['nullable', 'array'],
            'produks.*.nama_produk' => ['nullable', 'string', 'max:255'],
            'produks.*.harga' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('foto')) {
            if ($umkm->foto) {
                Storage::disk('public')->delete($umkm->foto);
            }
            $umkm->foto = $request->file('foto')->store('umkm', 'public');
        }

        DB::transaction(function () use ($umkm, $validated) {
            $umkm->update([
                'nama_usaha' => $validated['nama_usaha'],
                'nama_pemilik' => $validated['nama_pemilik'],
                'kategori' => $validated['kategori'],
                'whatsapp' => $validated['whatsapp'],
                'alamat' => $validated['alamat'],
                'lokasi_maps' => $validated['lokasi_maps'] ?? null,
                'jam_buka' => $validated['jam_buka'] ?? null,
                'jam_tutup' => $validated['jam_tutup'] ?? null,
                'foto' => $umkm->foto,
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            if (array_key_exists('produks', $validated)) {
                $umkm->produks()->delete();
                foreach ($validated['produks'] ?? [] as $item) {
                    $namaProduk = trim((string) ($item['nama_produk'] ?? ''));
                    if ($namaProduk !== '' && isset($item['harga']) && $item['harga'] !== '') {
                        $umkm->produks()->create([
                            'nama_produk' => $namaProduk,
                            'kategori_produk' => $validated['kategori'],
                            'harga' => (int) $item['harga'],
                        ]);
                    }
                }
            }
        });

        return redirect()
            ->route('pelaku-umkm.usaha.index')
            ->with('success', 'Data usaha berhasil diperbarui.');
    }
}
