<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\PeminjamanFasilitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeminjamanFasilitasController extends Controller
{
    public function indexWarga(): View
    {
        $fasilitasList = Fasilitas::orderBy('id')->get();

        return view('layanan.peminjaman-fasilitas.index', compact('fasilitasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'fasilitas_id' => ['required', 'exists:fasilitas,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan' => ['required', 'string', 'max:1000'],
        ]);

        $fasilitas = Fasilitas::findOrFail($validated['fasilitas_id']);
        if ($validated['jumlah'] > $fasilitas->jumlah_tersedia) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => "Jumlah melebihi stok tersedia ({$fasilitas->jumlah_tersedia} unit)."]);
        }

        PeminjamanFasilitas::create([
            'user_id' => Auth::id(),
            'fasilitas_id' => $fasilitas->id,
            'nama_peminjam' => $validated['nama_peminjam'],
            'no_whatsapp' => $validated['no_whatsapp'],
            'jumlah' => $validated['jumlah'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'keperluan' => $validated['keperluan'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('layanan.peminjaman-fasilitas.index')
            ->with('success', 'Pengajuan peminjaman fasilitas berhasil dikirim.');
    }

    public function pengelolaan(): View
    {
        $peminjamans = PeminjamanFasilitas::with('fasilitas')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('layanan.peminjaman-fasilitas.pengelolaan', compact('peminjamans'));
    }

    public function updateStatus(Request $request, PeminjamanFasilitas $peminjaman): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'disetujui', 'ditolak', 'selesai'])],
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $peminjaman->status;

        if ($newStatus !== $oldStatus) {
            DB::transaction(function () use ($peminjaman, $oldStatus, $newStatus) {
                $fasilitas = Fasilitas::lockForUpdate()->findOrFail($peminjaman->fasilitas_id);

                if ($oldStatus !== 'disetujui' && $newStatus === 'disetujui') {
                    if ($peminjaman->jumlah > $fasilitas->jumlah_tersedia) {
                        throw ValidationException::withMessages([
                            'status' => "Stok fasilitas {$fasilitas->nama} tidak mencukupi (tersedia {$fasilitas->jumlah_tersedia} unit).",
                        ]);
                    }
                    $fasilitas->decrement('jumlah_tersedia', $peminjaman->jumlah);
                } elseif ($oldStatus === 'disetujui' && $newStatus !== 'disetujui') {
                    $restored = min($fasilitas->jumlah_total, $fasilitas->jumlah_tersedia + $peminjaman->jumlah);
                    $fasilitas->update(['jumlah_tersedia' => $restored]);
                }

                $peminjaman->update(['status' => $newStatus]);
            });
        }

        return redirect()
            ->route('layanan.peminjaman-fasilitas.pengelolaan')
            ->with('success', 'Status peminjaman berhasil diperbarui.');
    }
}
