<?php

use App\Http\Controllers\Bendahara\DashboardController as BendaharaDashboard;
use App\Http\Controllers\KetuaRt\DashboardController as KetuaRtDashboard;
use App\Http\Controllers\Layanan\DataWargaController;
use App\Http\Controllers\Layanan\InformasiController;
use App\Http\Controllers\Layanan\IuranController;
use App\Http\Controllers\Layanan\JadwalRondaController;
use App\Http\Controllers\Layanan\KegiatanController;
use App\Http\Controllers\Layanan\PeminjamanFasilitasController;
use App\Http\Controllers\Layanan\PengaduanController;
use App\Http\Controllers\Layanan\SuratPengantarController;
use App\Http\Controllers\Layanan\UmkmController;
use App\Http\Controllers\PelakuUmkm\DashboardController as UmkmDashboard;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Sekretaris\DashboardController as SekretarisDashboard;
use App\Http\Controllers\SeksiKeamanan\DashboardController as KeamananDashboard;
use App\Http\Controllers\SeksiKegiatanHumas\DashboardController as KegiatanDashboard;
use App\Http\Controllers\Warga\DashboardController as WargaDashboard;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if (in_array($role, User::ROLES, true)) {
            return redirect()->route($role . '.dashboard');
        }

        Auth::logout();
    }

    return redirect()->route('login');
});

Route::middleware('auth')->get('/dashboard', function () {
    $role = Auth::user()->role;
    if (in_array($role, User::ROLES, true)) {
        return redirect()->route($role . '.dashboard');
    }

    abort(403, 'Role akun tidak dikenali.');
})->name('dashboard');

// ==================================================
// DASHBOARD BERDASARKAN ROLE
// ==================================================

Route::middleware(['auth', 'role:ketua_rt'])->group(function () {
    Route::get('/ketua-rt/dashboard', [KetuaRtDashboard::class, 'index'])
        ->name('ketua_rt.dashboard');
});

Route::middleware(['auth', 'role:bendahara'])->group(function () {
    Route::get('/bendahara/dashboard', [BendaharaDashboard::class, 'index'])
        ->name('bendahara.dashboard');
});

Route::middleware(['auth', 'role:sekretaris'])->group(function () {
    Route::get('/sekretaris/dashboard', [SekretarisDashboard::class, 'index'])
        ->name('sekretaris.dashboard');
});

Route::middleware(['auth', 'role:seksi_keamanan'])->group(function () {
    Route::get('/seksi-keamanan/dashboard', [KeamananDashboard::class, 'index'])
        ->name('seksi_keamanan.dashboard');
});

Route::middleware(['auth', 'role:seksi_kegiatan_humas'])->group(function () {
    Route::get('/seksi-kegiatan-humas/dashboard', [KegiatanDashboard::class, 'index'])
        ->name('seksi_kegiatan_humas.dashboard');
});

Route::middleware(['auth', 'role:warga'])->group(function () {
    Route::get('/warga/dashboard', [WargaDashboard::class, 'index'])
        ->name('warga.dashboard');
});

Route::middleware(['auth', 'role:pelaku_umkm'])->group(function () {
    Route::get('/pelaku-umkm/dashboard', [UmkmDashboard::class, 'index'])
        ->name('pelaku_umkm.dashboard');
});

// ==================================================
// LAYANAN PELAKU UMKM
// ==================================================

Route::middleware(['auth', 'role:pelaku_umkm'])
    ->prefix('pelaku-umkm/usaha')
    ->name('pelaku-umkm.usaha.')
    ->group(function () {
        Route::get('/', [UmkmController::class, 'usahaSaya'])->name('index');
        Route::get('/tambah', [UmkmController::class, 'create'])->name('tambah');
        Route::post('/', [UmkmController::class, 'store'])->name('store');
        Route::get('/edit', [UmkmController::class, 'edit'])->name('edit');
        Route::put('/', [UmkmController::class, 'update'])->name('update');
    });

// ==================================================
// LAYANAN UMUM
// ==================================================

Route::middleware('auth')->group(function () {

    Route::get('/layanan', function () {
        return view('layanan.index');
    })->name('layanan.index');

    // --------------------------------------------------
    // INFORMASI DAN PENGUMUMAN
    // --------------------------------------------------
    Route::prefix('layanan/informasi')
        ->name('layanan.informasi.')
        ->group(function () {
            Route::get('/', [InformasiController::class, 'index'])->name('index');

            Route::middleware('role:ketua_rt,sekretaris,seksi_kegiatan_humas')->group(function () {
                Route::get('/tambah', [InformasiController::class, 'create'])->name('tambah');
                Route::post('/', [InformasiController::class, 'store'])->name('store');
                Route::get('/edit/{informasi}', [InformasiController::class, 'edit'])->name('edit');
                Route::put('/{informasi}', [InformasiController::class, 'update'])->name('update');
                Route::delete('/{informasi}', [InformasiController::class, 'destroy'])->name('destroy');
            });

            Route::get('/detail/{informasi}', [InformasiController::class, 'show'])->name('detail');
        });

    // --------------------------------------------------
    // IURAN WARGA
    // --------------------------------------------------
    Route::prefix('layanan/iuran')
        ->name('layanan.iuran.')
        ->group(function () {
            Route::get('/', [IuranController::class, 'index'])->name('index');

            Route::middleware('role:bendahara')->group(function () {
                Route::get('/tambah', [IuranController::class, 'create'])->name('tambah');
                Route::post('/', [IuranController::class, 'store'])->name('store');
                Route::get('/edit/{iuran}', [IuranController::class, 'edit'])->name('edit');
                Route::put('/{iuran}', [IuranController::class, 'update'])->name('update');
                Route::delete('/{iuran}', [IuranController::class, 'destroy'])->name('destroy');
            });
        });

    // --------------------------------------------------
    // JADWAL RONDA
    // --------------------------------------------------
    Route::prefix('layanan/jadwal-ronda')
        ->name('layanan.jadwal-ronda.')
        ->group(function () {
            Route::get('/', [JadwalRondaController::class, 'indexWarga'])->name('index');
        });

    Route::middleware('role:ketua_rt,seksi_keamanan,seksi_kegiatan_humas')
        ->prefix('seksi-keamanan/jadwal-ronda')
        ->name('seksi-keamanan.jadwal-ronda.')
        ->group(function () {
            Route::get('/', [JadwalRondaController::class, 'indexAdmin'])->name('index');
            Route::get('/tambah', [JadwalRondaController::class, 'create'])->name('tambah');
            Route::post('/', [JadwalRondaController::class, 'store'])->name('store');
            Route::get('/edit/{jadwalRonda}', [JadwalRondaController::class, 'edit'])->name('edit');
            Route::put('/{jadwalRonda}', [JadwalRondaController::class, 'update'])->name('update');
            Route::delete('/{jadwalRonda}', [JadwalRondaController::class, 'destroy'])->name('destroy');
        });

    // --------------------------------------------------
    // PENGADUAN
    // --------------------------------------------------
    Route::middleware('role:ketua_rt,seksi_keamanan,seksi_kegiatan_humas')
        ->prefix('seksi-keamanan/pengaduan')
        ->name('seksi-keamanan.pengaduan.')
        ->group(function () {
            Route::get('/', [PengaduanController::class, 'indexAdmin'])->name('index');
            Route::get('/detail/{pengaduan}', [PengaduanController::class, 'showAdmin'])->name('detail');
            Route::patch('/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('update-status');
        });

    Route::prefix('layanan/pengaduan')
        ->name('layanan.pengaduan.')
        ->group(function () {
            Route::get('/', [PengaduanController::class, 'indexWarga'])->name('index');
            Route::post('/', [PengaduanController::class, 'store'])->name('store');
        });

    // --------------------------------------------------
    // DIREKTORI UMKM
    // --------------------------------------------------
    Route::prefix('layanan/direktori-umkm')
        ->name('layanan.direktori-umkm.')
        ->group(function () {
            Route::get('/', [UmkmController::class, 'direktori'])->name('index');
        });

    // --------------------------------------------------
    // KEGIATAN WARGA
    // --------------------------------------------------
    Route::prefix('layanan/kegiatan')
        ->name('layanan.kegiatan.')
        ->group(function () {
            Route::get('/', [KegiatanController::class, 'indexWarga'])->name('index');
        });

    Route::middleware('role:ketua_rt,seksi_keamanan,seksi_kegiatan_humas')
        ->prefix('seksi-keamanan/kegiatan')
        ->name('seksi-keamanan.kegiatan.')
        ->group(function () {
            Route::get('/', [KegiatanController::class, 'indexAdmin'])->name('index');
            Route::get('/tambah', [KegiatanController::class, 'create'])->name('tambah');
            Route::post('/', [KegiatanController::class, 'store'])->name('store');
            Route::get('/edit/{kegiatan}', [KegiatanController::class, 'edit'])->name('edit');
            Route::put('/{kegiatan}', [KegiatanController::class, 'update'])->name('update');
            Route::delete('/{kegiatan}', [KegiatanController::class, 'destroy'])->name('destroy');
        });

    // --------------------------------------------------
    // PEMINJAMAN FASILITAS RT
    // --------------------------------------------------
    Route::prefix('layanan/peminjaman-fasilitas')
        ->name('layanan.peminjaman-fasilitas.')
        ->group(function () {
            Route::get('/', [PeminjamanFasilitasController::class, 'indexWarga'])->name('index');
            Route::post('/', [PeminjamanFasilitasController::class, 'store'])->name('store');

            Route::middleware('role:ketua_rt,seksi_kegiatan_humas,seksi_keamanan')->group(function () {
                Route::get('/pengelolaan', [PeminjamanFasilitasController::class, 'pengelolaan'])->name('pengelolaan');
                Route::patch('/{peminjaman}/status', [PeminjamanFasilitasController::class, 'updateStatus'])->name('update-status');
            });
        });

    // --------------------------------------------------
    // SURAT PENGANTAR
    // --------------------------------------------------
    Route::prefix('layanan/surat-pengantar')
        ->name('layanan.surat-pengantar.')
        ->group(function () {
            Route::get('/', [SuratPengantarController::class, 'indexWarga'])->name('index');
            Route::post('/', [SuratPengantarController::class, 'store'])->name('store');
        });

    Route::middleware('role:ketua_rt,sekretaris')
        ->prefix('ketua-rt/surat-pengantar')
        ->name('ketua-rt.surat-pengantar.')
        ->group(function () {
            Route::get('/', [SuratPengantarController::class, 'indexAdmin'])->name('index');
            Route::patch('/{suratPengantar}/status', [SuratPengantarController::class, 'updateStatus'])->name('update-status');
        });

    Route::middleware('role:ketua_rt,sekretaris')
        ->get('/sekretaris/surat-pengantar', [SuratPengantarController::class, 'indexAdmin'])
        ->name('sekretaris.surat-pengantar.index');

    // --------------------------------------------------
    // DATA WARGA (Khusus Ketua RT & Sekretaris - UU PDP)
    // --------------------------------------------------
    Route::middleware('role:ketua_rt,sekretaris')
        ->prefix('layanan/data-warga')
        ->name('layanan.data-warga.')
        ->group(function () {
            Route::get('/', [DataWargaController::class, 'index'])->name('index');
            Route::get('/tambah', [DataWargaController::class, 'create'])->name('tambah');
            Route::post('/', [DataWargaController::class, 'store'])->name('store');
            Route::get('/edit/{warga}', [DataWargaController::class, 'edit'])->name('edit');
            Route::put('/{warga}', [DataWargaController::class, 'update'])->name('update');
            Route::delete('/{warga}', [DataWargaController::class, 'destroy'])->name('destroy');
        });
});

// ==================================================
// PROFILE
// ==================================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==================================================
// AUTHENTICATION
// ==================================================

require __DIR__.'/auth.php';
