<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\Warga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DataWargaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $wargas = Warga::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('no_kk', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->get();

        $totalWarga = Warga::count();
        $totalLakiLaki = Warga::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Warga::where('jenis_kelamin', 'P')->count();

        return view('layanan.data-warga.index', compact(
            'wargas',
            'totalWarga',
            'totalLakiLaki',
            'totalPerempuan',
            'search'
        ));
    }

    public function create(): View
    {
        return view('layanan.data-warga.tambah');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:wargas,nik'],
            'no_kk' => ['required', 'digits:16'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status_keluarga' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:500'],
        ]);

        Warga::create($validated);

        return redirect()
            ->route('layanan.data-warga.index')
            ->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function edit(Warga $warga): View
    {
        return view('layanan.data-warga.edit', compact('warga'));
    }

    public function update(Request $request, Warga $warga): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', Rule::unique('wargas', 'nik')->ignore($warga->id)],
            'no_kk' => ['required', 'digits:16'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status_keluarga' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:500'],
        ]);

        $warga->update($validated);

        return redirect()
            ->route('layanan.data-warga.index')
            ->with('success', 'Data warga berhasil diperbarui.');
    }

    public function destroy(Warga $warga): RedirectResponse
    {
        $warga->delete();

        return redirect()
            ->route('layanan.data-warga.index')
            ->with('success', 'Data warga berhasil dihapus.');
    }
}
