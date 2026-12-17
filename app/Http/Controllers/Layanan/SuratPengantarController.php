<?php

namespace App\Http\Controllers\Layanan;

use App\Http\Controllers\Controller;
use App\Models\SuratPengantar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuratPengantarController extends Controller
{
    public function indexWarga(): View
    {
        return view('layanan.surat-pengantar.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'jenis_surat' => ['required', 'string', 'max:100'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'dokumen_pendukung' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $dokumenPath = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $dokumenPath = $request->file('dokumen_pendukung')->store('surat-pengantar', 'public');
        }

        SuratPengantar::create([
            'user_id' => Auth::id(),
            'nama_lengkap' => $validated['nama_lengkap'],
            'nik' => $validated['nik'],
            'no_whatsapp' => $validated['no_whatsapp'],
            'jenis_surat' => $validated['jenis_surat'],
            'keperluan' => $validated['keperluan'],
            'dokumen_pendukung' => $dokumenPath,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('layanan.surat-pengantar.index')
            ->with('success', 'Permohonan surat pengantar berhasil diajukan.');
    }

    public function indexAdmin(): View
    {
        $surats = SuratPengantar::with('user')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $totalPengajuan = $surats->count();
        $menunggu = $surats->where('status', 'Menunggu')->count();
        $disetujui = $surats->where('status', 'Disetujui')->count();
        $ditolak = $surats->where('status', 'Ditolak')->count();

        return view('layanan.surat-pengantar.ketua-rt.index', compact(
            'surats',
            'totalPengajuan',
            'menunggu',
            'disetujui',
            'ditolak'
        ));
    }

    public function updateStatus(Request $request, SuratPengantar $suratPengantar): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Menunggu', 'Disetujui', 'Ditolak'])],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $suratPengantar->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? $suratPengantar->catatan_admin,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        $routeName = Auth::user()->role === 'sekretaris'
            ? 'sekretaris.surat-pengantar.index'
            : 'ketua-rt.surat-pengantar.index';

        return redirect()
            ->route($routeName)
            ->with('success', 'Status pengajuan surat berhasil diperbarui.');
    }
}
