<?php

namespace Tests\Feature;

use App\Models\Fasilitas;
use App\Models\Informasi;
use App\Models\Iuran;
use App\Models\JadwalRonda;
use App\Models\Kegiatan;
use App\Models\PeminjamanFasilitas;
use App\Models\Pengaduan;
use App\Models\SuratPengantar;
use App\Models\Umkm;
use App\Models\User;
use App\Models\Warga;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SistemInformasiRtBackendTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_database_seeder_populates_all_roles_and_initial_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'ketuart@gmail.com', 'role' => 'ketua_rt']);
        $this->assertDatabaseHas('users', ['email' => 'bendahara@gmail.com', 'role' => 'bendahara']);
        $this->assertDatabaseHas('users', ['email' => 'sekretaris@gmail.com', 'role' => 'sekretaris']);
        $this->assertDatabaseHas('users', ['email' => 'keamanan@gmail.com', 'role' => 'seksi_keamanan']);
        $this->assertDatabaseHas('users', ['email' => 'humas@gmail.com', 'role' => 'seksi_kegiatan_humas']);
        $this->assertDatabaseHas('users', ['email' => 'warga@gmail.com', 'role' => 'warga']);
        $this->assertDatabaseHas('users', ['email' => 'umkm@gmail.com', 'role' => 'pelaku_umkm']);

        $this->assertGreaterThanOrEqual(4, Warga::count());
        $this->assertGreaterThanOrEqual(1, Informasi::count());
        $this->assertGreaterThanOrEqual(5, Iuran::count());
        $this->assertGreaterThanOrEqual(7, JadwalRonda::count());
        $this->assertGreaterThanOrEqual(3, Pengaduan::count());
        $this->assertGreaterThanOrEqual(1, Umkm::count());
        $this->assertGreaterThanOrEqual(3, Kegiatan::count());
        $this->assertGreaterThanOrEqual(4, Fasilitas::count());
        $this->assertGreaterThanOrEqual(3, PeminjamanFasilitas::count());
        $this->assertGreaterThanOrEqual(4, SuratPengantar::count());
    }

    public function test_all_role_dashboards_render_successfully_and_enforce_rbac(): void
    {
        $this->seed(DatabaseSeeder::class);

        $roleRoutes = [
            'ketua_rt' => 'ketua_rt.dashboard',
            'bendahara' => 'bendahara.dashboard',
            'sekretaris' => 'sekretaris.dashboard',
            'seksi_keamanan' => 'seksi_keamanan.dashboard',
            'seksi_kegiatan_humas' => 'seksi_kegiatan_humas.dashboard',
            'warga' => 'warga.dashboard',
            'pelaku_umkm' => 'pelaku_umkm.dashboard',
        ];

        foreach ($roleRoutes as $role => $routeName) {
            $user = User::where('role', $role)->firstOrFail();
            $this->actingAs($user)
                ->get(route($routeName))
                ->assertOk();
        }

        // Warga cannot access Ketua RT dashboard
        $warga = User::where('role', 'warga')->firstOrFail();
        $this->actingAs($warga)
            ->get(route('ketua_rt.dashboard'))
            ->assertForbidden();
    }

    public function test_data_warga_crud_and_uu_pdp_privacy_restriction(): void
    {
        $sekretaris = $this->createUserWithRole('sekretaris');
        $warga = $this->createUserWithRole('warga');

        // Warga must be blocked from viewing/managing sensitive NIK/KK data
        $this->actingAs($warga)
            ->get(route('layanan.data-warga.index'))
            ->assertForbidden();

        // Sekretaris can create, search, edit, and delete warga
        $this->actingAs($sekretaris)
            ->post(route('layanan.data-warga.store'), [
                'nama' => 'Ahmad Fauzi',
                'nik' => '3273010101910009',
                'no_kk' => '3273010101910008',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1991-05-10',
                'no_hp' => '081299998888',
                'status_keluarga' => 'Kepala Keluarga',
                'alamat' => 'Jl. Anggrek No. 12',
            ])
            ->assertRedirect(route('layanan.data-warga.index'));

        $created = Warga::where('nik', '3273010101910009')->firstOrFail();

        $this->actingAs($sekretaris)
            ->get(route('layanan.data-warga.index', ['q' => 'Ahmad']))
            ->assertOk()
            ->assertSee('Ahmad Fauzi');

        $this->actingAs($sekretaris)
            ->put(route('layanan.data-warga.update', $created), [
                'nama' => 'Ahmad Fauzi Updated',
                'nik' => '3273010101910009',
                'no_kk' => '3273010101910008',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1991-05-10',
                'no_hp' => '081299998888',
                'status_keluarga' => 'Kepala Keluarga',
                'alamat' => 'Jl. Anggrek No. 14',
            ])
            ->assertRedirect(route('layanan.data-warga.index'));

        $this->assertDatabaseHas('wargas', ['id' => $created->id, 'nama' => 'Ahmad Fauzi Updated']);

        $this->actingAs($sekretaris)
            ->delete(route('layanan.data-warga.destroy', $created))
            ->assertRedirect(route('layanan.data-warga.index'));

        $this->assertDatabaseMissing('wargas', ['id' => $created->id]);
    }

    public function test_informasi_crud_and_role_restriction(): void
    {
        $ketuaRt = $this->createUserWithRole('ketua_rt');
        $warga = $this->createUserWithRole('warga');

        $this->actingAs($warga)
            ->get(route('layanan.informasi.tambah'))
            ->assertForbidden();

        $this->actingAs($ketuaRt)
            ->post(route('layanan.informasi.store'), [
                'kategori' => 'Pengumuman',
                'judul' => 'Rapat Bulanan RT',
                'tanggal' => '2026-12-22',
                'waktu' => '19:30',
                'isi' => 'Rapat koordinasi warga di balai RT.',
                'tempat_kegiatan' => 'Balai RT',
            ])
            ->assertRedirect(route('layanan.informasi.index'));

        $info = Informasi::where('judul', 'Rapat Bulanan RT')->firstOrFail();

        $this->actingAs($warga)
            ->get(route('layanan.informasi.detail', $info))
            ->assertOk()
            ->assertSee('Rapat Bulanan RT');

        $this->actingAs($ketuaRt)
            ->put(route('layanan.informasi.update', $info), [
                'kategori' => 'Informasi RT',
                'judul' => 'Rapat Bulanan RT Revisi',
                'tanggal' => '2026-12-23',
                'waktu' => '20:00',
                'isi' => 'Jadwal rapat digeser satu hari.',
            ])
            ->assertRedirect(route('layanan.informasi.index'));

        $this->assertDatabaseHas('informasis', ['id' => $info->id, 'judul' => 'Rapat Bulanan RT Revisi']);
    }

    public function test_iuran_crud_and_filter_only_bendahara_can_modify(): void
    {
        $bendahara = $this->createUserWithRole('bendahara');
        $warga = $this->createUserWithRole('warga');

        $this->actingAs($warga)
            ->get(route('layanan.iuran.tambah'))
            ->assertForbidden();

        $this->actingAs($bendahara)
            ->post(route('layanan.iuran.store'), [
                'bulan' => 'Januari',
                'tahun' => 2027,
                'total_dana' => 1250000,
                'keterangan' => 'Iuran awal tahun 2027',
            ])
            ->assertRedirect(route('layanan.iuran.index'));

        $iuran = Iuran::where('bulan', 'Januari')->where('tahun', 2027)->firstOrFail();

        $this->actingAs($warga)
            ->get(route('layanan.iuran.index', ['bulan' => 'Januari', 'tahun' => 2027]))
            ->assertOk()
            ->assertSee('Rp1.250.000');

        $this->actingAs($bendahara)
            ->put(route('layanan.iuran.update', $iuran), [
                'bulan' => 'Januari',
                'tahun' => 2027,
                'total_dana' => 1300000,
                'keterangan' => 'Revisi iuran Januari 2027',
            ])
            ->assertRedirect(route('layanan.iuran.index'));

        $this->assertDatabaseHas('iurans', ['id' => $iuran->id, 'total_dana' => 1300000]);
    }

    public function test_jadwal_ronda_crud_and_warga_view(): void
    {
        $keamanan = $this->createUserWithRole('seksi_keamanan');
        $warga = $this->createUserWithRole('warga');

        $this->actingAs($warga)
            ->get(route('seksi-keamanan.jadwal-ronda.index'))
            ->assertForbidden();

        $this->actingAs($keamanan)
            ->post(route('seksi-keamanan.jadwal-ronda.store'), [
                'hari' => 'Senin',
                'anggota' => 'Budi, Anton, Rian',
                'keterangan' => 'Pos Utama',
            ])
            ->assertRedirect(route('seksi-keamanan.jadwal-ronda.index'));

        $jadwal = JadwalRonda::firstOrFail();

        $this->actingAs($warga)
            ->get(route('layanan.jadwal-ronda.index'))
            ->assertOk()
            ->assertSee('Budi, Anton, Rian');

        $this->actingAs($keamanan)
            ->put(route('seksi-keamanan.jadwal-ronda.update', $jadwal), [
                'hari' => 'Selasa',
                'regu' => 'Regu 2',
                'anggota' => 'Budi, Anton, Rian, Eko',
            ])
            ->assertRedirect(route('seksi-keamanan.jadwal-ronda.index'));

        $this->assertDatabaseHas('jadwal_rondas', ['id' => $jadwal->id, 'hari' => 'Selasa']);
    }

    public function test_pengaduan_submission_with_photo_and_status_update(): void
    {
        Storage::fake('public');
        $warga = $this->createUserWithRole('warga');
        $keamanan = $this->createUserWithRole('seksi_keamanan');

        $this->actingAs($warga)
            ->post(route('layanan.pengaduan.store'), [
                'judul' => 'Selokan Tersumbat',
                'kategori' => 'Kebersihan Lingkungan',
                'lokasi' => 'Depan Blok C',
                'deskripsi' => 'Air meluap saat hujan deras.',
                'foto' => UploadedFile::fake()->image('selokan.jpg'),
            ])
            ->assertRedirect(route('layanan.pengaduan.index'));

        $pengaduan = Pengaduan::where('judul', 'Selokan Tersumbat')->firstOrFail();
        Storage::disk('public')->assertExists($pengaduan->foto);

        $this->actingAs($keamanan)
            ->patch(route('seksi-keamanan.pengaduan.update-status', $pengaduan), [
                'status' => 'Selesai',
            ])
            ->assertRedirect(route('seksi-keamanan.pengaduan.index'));

        $this->assertDatabaseHas('pengaduans', ['id' => $pengaduan->id, 'status' => 'Selesai']);
    }

    public function test_umkm_crud_and_direktori_search(): void
    {
        $pelakuUmkm = $this->createUserWithRole('pelaku_umkm');
        $warga = $this->createUserWithRole('warga');

        $this->actingAs($pelakuUmkm)
            ->post(route('pelaku-umkm.usaha.store'), [
                'nama_usaha' => 'Bakso Mas Joko',
                'nama_pemilik' => 'Joko',
                'kategori' => 'Makanan',
                'whatsapp' => '081234567890',
                'alamat' => 'Jl. Mawar No. 3',
                'nama_produk' => 'Bakso Urat',
                'harga' => 18000,
            ])
            ->assertRedirect(route('pelaku-umkm.usaha.index'));

        $this->actingAs($warga)
            ->get(route('layanan.direktori-umkm.index', ['q' => 'Bakso Urat']))
            ->assertOk()
            ->assertSee('Bakso Mas Joko');

        $this->actingAs($pelakuUmkm)
            ->put(route('pelaku-umkm.usaha.update'), [
                'nama_usaha' => 'Bakso Mas Joko Spesial',
                'nama_pemilik' => 'Joko',
                'kategori' => 'Makanan',
                'whatsapp' => '081234567890',
                'alamat' => 'Jl. Mawar No. 3',
                'produks' => [
                    ['nama_produk' => 'Bakso Urat', 'harga' => 20000],
                    ['nama_produk' => 'Es Jeruk', 'harga' => 6000],
                ],
            ])
            ->assertRedirect(route('pelaku-umkm.usaha.index'));

        $this->assertDatabaseHas('umkms', ['nama_usaha' => 'Bakso Mas Joko Spesial']);
        $this->assertDatabaseHas('umkm_produks', ['nama_produk' => 'Es Jeruk', 'harga' => 6000]);
    }

    public function test_kegiatan_crud_and_warga_filter(): void
    {
        $humas = $this->createUserWithRole('seksi_kegiatan_humas');
        $warga = $this->createUserWithRole('warga');

        $this->actingAs($humas)
            ->post(route('seksi-keamanan.kegiatan.store'), [
                'nama_kegiatan' => 'Lomba 17 Agustus',
                'tanggal' => '2026-08-17',
                'waktu' => '08:00',
                'lokasi' => 'Lapangan RT',
                'deskripsi' => 'Lomba kemerdekaan untuk warga.',
            ])
            ->assertRedirect(route('seksi-keamanan.kegiatan.index'));

        $this->actingAs($warga)
            ->get(route('layanan.kegiatan.index', ['bulan' => 'Agustus', 'tahun' => 2026]))
            ->assertOk()
            ->assertSee('Lomba 17 Agustus');
    }

    public function test_peminjaman_fasilitas_updates_stock_on_approval(): void
    {
        $warga = $this->createUserWithRole('warga');
        $humas = $this->createUserWithRole('seksi_kegiatan_humas');
        $kursi = Fasilitas::create([
            'nama' => 'Kursi Plastik',
            'jumlah_total' => 50,
            'jumlah_tersedia' => 45,
        ]);

        $this->actingAs($warga)
            ->post(route('layanan.peminjaman-fasilitas.store'), [
                'nama_peminjam' => 'Warga Test',
                'no_whatsapp' => '081234567890',
                'fasilitas_id' => $kursi->id,
                'jumlah' => 10,
                'tanggal_pinjam' => '2026-12-20',
                'tanggal_kembali' => '2026-12-21',
                'keperluan' => 'Syukuran',
            ])
            ->assertRedirect(route('layanan.peminjaman-fasilitas.index'));

        $peminjaman = PeminjamanFasilitas::firstOrFail();

        $this->actingAs($humas)
            ->patch(route('layanan.peminjaman-fasilitas.update-status', $peminjaman), [
                'status' => 'disetujui',
            ])
            ->assertRedirect(route('layanan.peminjaman-fasilitas.pengelolaan'));

        $this->assertEquals(35, $kursi->fresh()->jumlah_tersedia);

        $this->actingAs($humas)
            ->patch(route('layanan.peminjaman-fasilitas.update-status', $peminjaman), [
                'status' => 'selesai',
            ])
            ->assertRedirect(route('layanan.peminjaman-fasilitas.pengelolaan'));

        $this->assertEquals(45, $kursi->fresh()->jumlah_tersedia);
    }

    public function test_surat_pengantar_submission_and_approval(): void
    {
        Storage::fake('public');
        $warga = $this->createUserWithRole('warga');
        $ketuaRt = $this->createUserWithRole('ketua_rt');

        $this->actingAs($warga)
            ->post(route('layanan.surat-pengantar.store'), [
                'nama_lengkap' => 'Budi Warga',
                'nik' => '3273010101900099',
                'no_whatsapp' => '081234567890',
                'jenis_surat' => 'Surat Pengantar KTP',
                'keperluan' => 'Pembuatan e-KTP baru',
                'dokumen_pendukung' => UploadedFile::fake()->create('kk.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('layanan.surat-pengantar.index'));

        $surat = SuratPengantar::where('nik', '3273010101900099')->firstOrFail();
        Storage::disk('public')->assertExists($surat->dokumen_pendukung);

        $this->actingAs($ketuaRt)
            ->patch(route('ketua-rt.surat-pengantar.update-status', $surat), [
                'status' => 'Disetujui',
                'catatan_admin' => 'Silakan ambil surat di rumah Ketua RT.',
            ])
            ->assertRedirect(route('ketua-rt.surat-pengantar.index'));

        $this->assertDatabaseHas('surat_pengantars', [
            'id' => $surat->id,
            'status' => 'Disetujui',
            'processed_by' => $ketuaRt->id,
        ]);
    }

    public function test_authenticated_user_hitting_root_or_login_does_not_loop(): void
    {
        $warga = $this->createUserWithRole('warga');

        $this->actingAs($warga)
            ->get('/')
            ->assertRedirect(route('warga.dashboard'));

        $this->actingAs($warga)
            ->get('/login')
            ->assertRedirect(route('warga.dashboard'));
    }

    public function test_guest_hitting_root_redirects_to_login_without_loop(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));

        $this->get('/login')
            ->assertOk();
    }

    public function test_every_layanan_get_route_renders_without_errors_for_authorized_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $ketuaRt = User::where('role', 'ketua_rt')->firstOrFail();
        $bendahara = User::where('role', 'bendahara')->firstOrFail();
        $sekretaris = User::where('role', 'sekretaris')->firstOrFail();
        $keamanan = User::where('role', 'seksi_keamanan')->firstOrFail();
        $humas = User::where('role', 'seksi_kegiatan_humas')->firstOrFail();
        $warga = User::where('role', 'warga')->firstOrFail();
        $pelakuUmkm = User::where('role', 'pelaku_umkm')->firstOrFail();

        $wargaRecord = Warga::firstOrFail();
        $infoRecord = Informasi::firstOrFail();
        $iuranRecord = Iuran::firstOrFail();
        $rondaRecord = JadwalRonda::firstOrFail();
        $pengaduanRecord = Pengaduan::firstOrFail();
        $kegiatanRecord = Kegiatan::firstOrFail();

        // Shared & Warga pages
        foreach ([$ketuaRt, $bendahara, $sekretaris, $keamanan, $humas, $warga, $pelakuUmkm] as $u) {
            $this->actingAs($u)->get(route('layanan.index'))->assertOk();
            $this->actingAs($u)->get(route('profile.edit'))->assertOk();
            $this->actingAs($u)->get(route('layanan.informasi.index'))->assertOk();
            $this->actingAs($u)->get(route('layanan.informasi.detail', $infoRecord))->assertOk();
            $this->actingAs($u)->get(route('layanan.iuran.index'))->assertOk();
            $this->actingAs($u)->get(route('layanan.jadwal-ronda.index'))->assertOk();
            $this->actingAs($u)->get(route('layanan.direktori-umkm.index'))->assertOk();
            $this->actingAs($u)->get(route('layanan.kegiatan.index'))->assertOk();
        }

        // Warga submission pages
        $this->actingAs($warga)->get(route('layanan.pengaduan.index'))->assertOk();
        $this->actingAs($warga)->get(route('layanan.peminjaman-fasilitas.index'))->assertOk();
        $this->actingAs($warga)->get(route('layanan.surat-pengantar.index'))->assertOk();

        // Ketua RT & Sekretaris pages
        foreach ([$ketuaRt, $sekretaris] as $u) {
            $this->actingAs($u)->get(route('layanan.data-warga.index'))->assertOk();
            $this->actingAs($u)->get(route('layanan.data-warga.tambah'))->assertOk();
            $this->actingAs($u)->get(route('layanan.data-warga.edit', $wargaRecord))->assertOk();
            $this->actingAs($u)->get(route('layanan.informasi.tambah'))->assertOk();
            $this->actingAs($u)->get(route('layanan.informasi.edit', $infoRecord))->assertOk();
            $this->actingAs($u)->get(route('ketua-rt.surat-pengantar.index'))->assertOk();
            $this->actingAs($u)->get(route('sekretaris.surat-pengantar.index'))->assertOk();
        }

        // Bendahara pages
        $this->actingAs($bendahara)->get(route('layanan.iuran.tambah'))->assertOk();
        $this->actingAs($bendahara)->get(route('layanan.iuran.edit', $iuranRecord))->assertOk();

        // Seksi Keamanan & Humas pages
        foreach ([$ketuaRt, $keamanan, $humas] as $u) {
            $this->actingAs($u)->get(route('seksi-keamanan.jadwal-ronda.index'))->assertOk();
            $this->actingAs($u)->get(route('seksi-keamanan.jadwal-ronda.tambah'))->assertOk();
            $this->actingAs($u)->get(route('seksi-keamanan.jadwal-ronda.edit', $rondaRecord))->assertOk();
            $this->actingAs($u)->get(route('seksi-keamanan.pengaduan.index'))->assertOk();
            $this->actingAs($u)->get(route('seksi-keamanan.pengaduan.detail', $pengaduanRecord))->assertOk();
            $this->actingAs($u)->get(route('seksi-keamanan.kegiatan.index'))->assertOk();
            $this->actingAs($u)->get(route('seksi-keamanan.kegiatan.tambah'))->assertOk();
            $this->actingAs($u)->get(route('seksi-keamanan.kegiatan.edit', $kegiatanRecord))->assertOk();
            $this->actingAs($u)->get(route('layanan.peminjaman-fasilitas.pengelolaan'))->assertOk();
        }

        // Pelaku UMKM pages (both with existing UMKM and fresh user without UMKM)
        $this->actingAs($pelakuUmkm)->get(route('pelaku-umkm.usaha.index'))->assertOk();
        $this->actingAs($pelakuUmkm)->get(route('pelaku-umkm.usaha.edit'))->assertOk();

        $freshUmkmUser = $this->createUserWithRole('pelaku_umkm');
        $this->actingAs($freshUmkmUser)->get(route('pelaku-umkm.usaha.index'))->assertOk();
        $this->actingAs($freshUmkmUser)->get(route('pelaku-umkm.usaha.tambah'))->assertOk();
    }

    public function test_peminjaman_approval_fails_gracefully_when_stock_is_insufficient(): void
    {
        $warga = $this->createUserWithRole('warga');
        $humas = $this->createUserWithRole('seksi_kegiatan_humas');
        $tenda = Fasilitas::create([
            'nama' => 'Tenda',
            'jumlah_total' => 2,
            'jumlah_tersedia' => 1,
        ]);

        $peminjaman = PeminjamanFasilitas::create([
            'user_id' => $warga->id,
            'fasilitas_id' => $tenda->id,
            'nama_peminjam' => 'Warga',
            'no_whatsapp' => '08123456789',
            'jumlah' => 2,
            'tanggal_pinjam' => '2026-12-20',
            'tanggal_kembali' => '2026-12-21',
            'keperluan' => 'Acara',
            'status' => 'menunggu',
        ]);

        $this->actingAs($humas)
            ->patch(route('layanan.peminjaman-fasilitas.update-status', $peminjaman), [
                'status' => 'disetujui',
            ])
            ->assertSessionHasErrors('status');

        $this->assertEquals('menunggu', $peminjaman->fresh()->status);
    }
}
