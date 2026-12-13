
<?php

use App\Http\Controllers\Bendahara\DashboardController as BendaharaDashboard;
use App\Http\Controllers\KetuaRt\DashboardController as KetuaRtDashboard;
use App\Http\Controllers\PelakuUmkm\DashboardController as UmkmDashboard;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Sekretaris\DashboardController as SekretarisDashboard;
use App\Http\Controllers\SeksiKeamanan\DashboardController as KeamananDashboard;
use App\Http\Controllers\SeksiKegiatanHumas\DashboardController as KegiatanDashboard;
use App\Http\Controllers\Warga\DashboardController as WargaDashboard;
use Illuminate\Support\Facades\Route;


// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==================================================
// DASHBOARD BERDASARKAN ROLE
// ==================================================

// Dashboard Ketua RT
Route::middleware(['auth', 'role:ketua_rt'])->group(function () {

    Route::get('/ketua-rt/dashboard', [KetuaRtDashboard::class, 'index'])
        ->name('ketua_rt.dashboard');

});

// Dashboard Bendahara
Route::middleware(['auth', 'role:bendahara'])->group(function () {

    Route::get('/bendahara/dashboard', [BendaharaDashboard::class, 'index'])
        ->name('bendahara.dashboard');

});

// Dashboard Sekretaris
Route::middleware(['auth', 'role:sekretaris'])->group(function () {

    Route::get('/sekretaris/dashboard', [SekretarisDashboard::class, 'index'])
        ->name('sekretaris.dashboard');

});

// Dashboard Seksi Keamanan
Route::middleware(['auth', 'role:seksi_keamanan'])->group(function () {

    Route::get('/seksi-keamanan/dashboard', [KeamananDashboard::class, 'index'])
        ->name('seksi_keamanan.dashboard');

});

// Dashboard Seksi Kegiatan dan Humas
Route::middleware(['auth', 'role:seksi_kegiatan_humas'])->group(function () {

    Route::get('/seksi-kegiatan-humas/dashboard', [KegiatanDashboard::class, 'index'])
        ->name('seksi_kegiatan_humas.dashboard');

});

// Dashboard Warga
Route::middleware(['auth', 'role:warga'])->group(function () {

    Route::get('/warga/dashboard', [WargaDashboard::class, 'index'])
        ->name('warga.dashboard');

});

// Dashboard Pelaku UMKM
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

        Route::get('/', function () {
            return view('layanan.usaha.pelaku-umkm.index');
        })->name('index');

        Route::get('/tambah', function () {
            return view('layanan.usaha.pelaku-umkm.tambah');
        })->name('tambah');

        Route::get('/edit', function () {
            return view('layanan.usaha.pelaku-umkm.edit');
        })->name('edit');

    });


// ==================================================
// LAYANAN UMUM
// ==================================================

Route::middleware('auth')->group(function () {

    // --------------------------------------------------
    // HALAMAN LAYANAN
    // --------------------------------------------------

    Route::get('/layanan', function () {
        return view('layanan.index');
    })->name('layanan.index');


    // --------------------------------------------------
    // INFORMASI DAN PENGUMUMAN
    // --------------------------------------------------

    Route::prefix('layanan/informasi')
        ->name('layanan.informasi.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.informasi.index');
            })->name('index');

            Route::get('/tambah', function () {
                return view('layanan.informasi.tambah');
            })->name('tambah');

            Route::get('/edit', function () {
                return view('layanan.informasi.edit');
            })->name('edit');

            Route::get('/detail', function () {
                return view('layanan.informasi.detail');
            })->name('detail');

        });


    // --------------------------------------------------
    // IURAN WARGA
    // --------------------------------------------------

    Route::prefix('layanan/iuran')
        ->name('layanan.iuran.')
        ->group(function () {

            // Melihat iuran
            Route::get('/', function () {
                return view('layanan.iuran.index');
            })->name('index');

            // Khusus Bendahara
            Route::middleware('role:bendahara')->group(function () {

                Route::get('/tambah', function () {
                    return view('layanan.iuran.tambah');
                })->name('tambah');

                Route::get('/edit', function () {
                    return view('layanan.iuran.edit');
                })->name('edit');

            });

        });


    // --------------------------------------------------
    // JADWAL RONDA
    // --------------------------------------------------

    // Melihat jadwal ronda
    Route::prefix('layanan/jadwal-ronda')
        ->name('layanan.jadwal-ronda.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.jadwal-ronda.index');
            })->name('index');

        });

    // Mengelola jadwal ronda
    Route::prefix('seksi-keamanan/jadwal-ronda')
        ->name('seksi-keamanan.jadwal-ronda.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.jadwal-ronda.seksi-keamanan.index');
            })->name('index');

            Route::get('/tambah', function () {
                return view('layanan.jadwal-ronda.seksi-keamanan.tambah');
            })->name('tambah');

            Route::get('/edit', function () {
                return view('layanan.jadwal-ronda.seksi-keamanan.edit');
            })->name('edit');

        });


    // --------------------------------------------------
    // PENGADUAN
    // --------------------------------------------------

    // Mengelola pengaduan oleh Seksi Keamanan
    Route::prefix('seksi-keamanan/pengaduan')
        ->name('seksi-keamanan.pengaduan.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.pengaduan.seksi-keamanan.index');
            })->name('index');

            Route::get('/detail', function () {
                return view('layanan.pengaduan.seksi-keamanan.detail');
            })->name('detail');

        });

    // Halaman pengaduan warga
    Route::prefix('layanan/pengaduan')
        ->name('layanan.pengaduan.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.pengaduan.index');
            })->name('index');

        });


    // --------------------------------------------------
    // DIREKTORI UMKM
    // --------------------------------------------------

    Route::prefix('layanan/direktori-umkm')
        ->name('layanan.direktori-umkm.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.direktori-umkm.index');
            })->name('index');

        });


    // --------------------------------------------------
    // KEGIATAN WARGA
    // --------------------------------------------------

    // Melihat kegiatan warga
    Route::prefix('layanan/kegiatan')
        ->name('layanan.kegiatan.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.kegiatan-warga.index');
            })->name('index');

        });

    // Mengelola kegiatan warga
    Route::prefix('seksi-keamanan/kegiatan')
        ->name('seksi-keamanan.kegiatan.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.kegiatan-warga.seksi-keamanan.index');
            })->name('index');

            Route::get('/tambah', function () {
                return view('layanan.kegiatan-warga.seksi-keamanan.tambah');
            })->name('tambah');

            Route::get('/edit', function () {
                return view('layanan.kegiatan-warga.seksi-keamanan.edit');
            })->name('edit');

        });


    // --------------------------------------------------
    // PEMINJAMAN FASILITAS RT
    // --------------------------------------------------

    Route::prefix('layanan/peminjaman-fasilitas')
        ->name('layanan.peminjaman-fasilitas.')
        ->group(function () {

            // Halaman pengajuan peminjaman untuk warga
            Route::get('/', function () {
                return view('layanan.peminjaman-fasilitas.index');
            })->name('index');

            // Halaman pengelolaan peminjaman
            Route::get('/pengelolaan', function () {
                return view('layanan.peminjaman-fasilitas.pengelolaan');
            })
                ->middleware('role:ketua_rt,seksi_kegiatan_humas,seksi_keamanan')
                ->name('pengelolaan');

        });


    // --------------------------------------------------
    // SURAT PENGANTAR
    // --------------------------------------------------

    // Surat Pengantar Warga
    Route::prefix('layanan/surat-pengantar')
        ->name('layanan.surat-pengantar.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.surat-pengantar.index');
            })->name('index');

        });

    // Surat Pengantar Ketua RT
    Route::prefix('ketua-rt/surat-pengantar')
        ->name('ketua-rt.surat-pengantar.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.surat-pengantar.ketua-rt.index');
            })->name('index');

        });

    // Surat Pengantar Sekretaris
    Route::get('/sekretaris/surat-pengantar', function () {
        return view('layanan.surat-pengantar.ketua-rt.index');
    })->name('sekretaris.surat-pengantar.index');


    // --------------------------------------------------
    // DATA WARGA
    // --------------------------------------------------

    Route::prefix('layanan/data-warga')
        ->name('layanan.data-warga.')
        ->group(function () {

            Route::get('/', function () {
                return view('layanan.data-warga.index');
            })->name('index');

            Route::get('/tambah', function () {
                return view('layanan.data-warga.tambah');
            })->name('tambah');

            Route::get('/edit', function () {
                return view('layanan.data-warga.edit');
            })->name('edit');

        });

});


// ==================================================
// PROFILE
// ==================================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ==================================================
// AUTHENTICATION
// ==================================================

require __DIR__.'/auth.php';
