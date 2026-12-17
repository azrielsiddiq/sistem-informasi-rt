<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Informasi;
use App\Models\Iuran;
use App\Models\JadwalRonda;
use App\Models\Kegiatan;
use App\Models\PeminjamanFasilitas;
use App\Models\Pengaduan;
use App\Models\SuratPengantar;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Database\Seeder;

class LayananDataSeeder extends Seeder
{
    public function run(): void
    {
        $ketuaRt = User::where('role', 'ketua_rt')->first();
        $bendahara = User::where('role', 'bendahara')->first();
        $keamanan = User::where('role', 'seksi_keamanan')->first();
        $wargaUser = User::where('role', 'warga')->first();
        $umkmUser = User::where('role', 'pelaku_umkm')->first();

        // 1. Data Warga
        $wargas = [
            [
                'nama' => 'Budi Santoso',
                'nik' => '3273010101900001',
                'no_kk' => '3273010101900002',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1990-01-01',
                'no_hp' => '081234567890',
                'status_keluarga' => 'Kepala Keluarga',
                'alamat' => 'Jl. Melati No. 05',
            ],
            [
                'nama' => 'Siti Aminah',
                'nik' => '3273010201920001',
                'no_kk' => '3273010101900002',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1992-02-02',
                'no_hp' => '081234567891',
                'status_keluarga' => 'Istri',
                'alamat' => 'Jl. Melati No. 05',
            ],
            [
                'nama' => 'Andi Pratama',
                'nik' => '3273010301150001',
                'no_kk' => '3273010301150002',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Cimahi',
                'tanggal_lahir' => '2015-03-03',
                'no_hp' => '081234567892',
                'status_keluarga' => 'Anak',
                'alamat' => 'Jl. Kenanga No. 02',
            ],
            [
                'nama' => 'Dewi Lestari',
                'nik' => '3273010401980001',
                'no_kk' => '3273010401980002',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1998-04-04',
                'no_hp' => '081234567893',
                'status_keluarga' => 'Kepala Keluarga',
                'alamat' => 'Jl. Kenanga No. 03',
            ],
        ];

        foreach ($wargas as $warga) {
            Warga::updateOrCreate(['nik' => $warga['nik']], $warga);
        }

        // 2. Informasi dan Pengumuman
        Informasi::updateOrCreate(
            ['judul' => 'Pemberitahuan Kerja Bakti Lingkungan'],
            [
                'user_id' => $ketuaRt?->id,
                'kategori' => 'Pengumuman',
                'tanggal' => '2026-12-10',
                'waktu' => '08:00',
                'isi' => 'Diberitahukan kepada seluruh warga untuk mengikuti kegiatan kerja bakti bersama dalam rangka menjaga kebersihan dan kenyamanan lingkungan RT.',
                'hari_tanggal_kegiatan' => 'Minggu, 14 Desember 2026',
                'waktu_kegiatan' => '07.00 WIB - Selesai',
                'tempat_kegiatan' => 'Lingkungan RT',
            ]
        );

        // 3. Iuran dan Kas RT
        $iurans = [
            ['bulan' => 'Desember', 'tahun' => 2026, 'total_dana' => 1000000],
            ['bulan' => 'November', 'tahun' => 2026, 'total_dana' => 950000],
            ['bulan' => 'Oktober', 'tahun' => 2026, 'total_dana' => 1025000],
            ['bulan' => 'September', 'tahun' => 2026, 'total_dana' => 900000],
            ['bulan' => 'Agustus', 'tahun' => 2026, 'total_dana' => 1050000],
        ];

        foreach ($iurans as $iuran) {
            Iuran::updateOrCreate(
                ['bulan' => $iuran['bulan'], 'tahun' => $iuran['tahun']],
                [
                    'user_id' => $bendahara?->id,
                    'bulan_angka' => Iuran::bulanToAngka($iuran['bulan']),
                    'total_dana' => $iuran['total_dana'],
                    'nominal_per_kk' => 25000,
                    'keterangan' => "Dana iuran warga periode {$iuran['bulan']} {$iuran['tahun']}.",
                ]
            );
        }

        // 4. Jadwal Ronda
        $rondas = [
            ['hari' => 'Senin', 'regu' => 'Regu 1', 'wilayah' => 'RT 01', 'anggota' => 'Andi, Budi, Candra'],
            ['hari' => 'Selasa', 'regu' => 'Regu 2', 'wilayah' => 'RT 01', 'anggota' => 'Dedi, Eko, Fajar'],
            ['hari' => 'Rabu', 'regu' => 'Regu 3', 'wilayah' => 'RT 02', 'anggota' => 'Gilang, Hendra, Irfan'],
            ['hari' => 'Kamis', 'regu' => 'Regu 4', 'wilayah' => 'RT 02', 'anggota' => 'Joko, Kiki, Lukman'],
            ['hari' => 'Jumat', 'regu' => 'Regu 5', 'wilayah' => 'RT 03', 'anggota' => 'Maman, Nanda, Oki'],
            ['hari' => 'Sabtu', 'regu' => 'Regu 6', 'wilayah' => 'RT 03', 'anggota' => 'Putra, Rudi, Sandi'],
            ['hari' => 'Minggu', 'regu' => 'Regu 7', 'wilayah' => 'RT 01', 'anggota' => 'Tono, Wahyu, Yudi'],
        ];

        foreach ($rondas as $ronda) {
            JadwalRonda::updateOrCreate(
                ['hari' => $ronda['hari']],
                [
                    'user_id' => $keamanan?->id,
                    'regu' => $ronda['regu'],
                    'wilayah' => $ronda['wilayah'],
                    'waktu' => '22.00 - 04.00',
                    'anggota' => $ronda['anggota'],
                    'keterangan' => 'Ronda malam rutin lingkungan RT.',
                ]
            );
        }

        // 5. Pengaduan Lingkungan
        if ($wargaUser) {
            Pengaduan::updateOrCreate(
                ['judul' => 'Lampu jalan mati', 'user_id' => $wargaUser->id],
                [
                    'kategori' => 'Fasilitas Umum',
                    'lokasi' => 'Jalan RT 05 dekat pos ronda',
                    'deskripsi' => 'Lampu jalan sudah beberapa hari tidak menyala, sehingga kondisi jalan menjadi gelap pada malam hari.',
                    'status' => 'Baru',
                ]
            );

            Pengaduan::updateOrCreate(
                ['judul' => 'Kehilangan helm', 'user_id' => $wargaUser->id],
                [
                    'kategori' => 'Keamanan',
                    'lokasi' => 'Gang Melati Blok B',
                    'deskripsi' => 'Helm warga hilang saat diparkir di teras rumah pada malam hari.',
                    'status' => 'Selesai',
                ]
            );

            Pengaduan::updateOrCreate(
                ['judul' => 'Keributan malam hari', 'user_id' => $wargaUser->id],
                [
                    'kategori' => 'Ketertiban Warga',
                    'lokasi' => 'Lapangan RT 01',
                    'deskripsi' => 'Suara musik terlalu keras hingga larut malam.',
                    'status' => 'Baru',
                ]
            );
        }

        // 6. Direktori UMKM & Produk
        if ($umkmUser) {
            $umkm = Umkm::updateOrCreate(
                ['user_id' => $umkmUser->id],
                [
                    'nama_usaha' => 'Warung Makan Bu Siti',
                    'nama_pemilik' => 'Siti Aminah',
                    'kategori' => 'Makanan',
                    'whatsapp' => '081200000001',
                    'alamat' => 'Jl. Melati No. 10, RT 01 / RW 05',
                    'lokasi_maps' => 'https://www.google.com/maps/search/?api=1&query=Warung+Makan+Bu+Siti',
                    'jam_buka' => '08:00',
                    'jam_tutup' => '21:00',
                    'deskripsi' => 'Menyediakan berbagai makanan rumahan dengan harga terjangkau.',
                ]
            );

            $produks = [
                ['nama_produk' => 'Nasi Goreng', 'kategori_produk' => 'Makanan', 'harga' => 15000],
                ['nama_produk' => 'Mie Goreng', 'kategori_produk' => 'Makanan', 'harga' => 13000],
                ['nama_produk' => 'Ayam Geprek', 'kategori_produk' => 'Makanan', 'harga' => 17000],
            ];

            foreach ($produks as $produk) {
                UmkmProduk::updateOrCreate(
                    ['umkm_id' => $umkm->id, 'nama_produk' => $produk['nama_produk']],
                    [
                        'kategori_produk' => $produk['kategori_produk'],
                        'harga' => $produk['harga'],
                    ]
                );
            }
        }

        // 7. Kegiatan Warga
        $kegiatans = [
            [
                'nama_kegiatan' => 'Kerja Bakti Lingkungan',
                'tanggal' => '2026-12-20',
                'waktu' => '07:00',
                'lokasi' => 'Lingkungan RT',
                'deskripsi' => 'Membersihkan jalan dan selokan di lingkungan RT.',
            ],
            [
                'nama_kegiatan' => 'Rapat Warga',
                'tanggal' => '2026-12-06',
                'waktu' => '19:30',
                'lokasi' => 'Balai RT',
                'deskripsi' => 'Rapat evaluasi program keamanan dan iuran akhir tahun.',
            ],
            [
                'nama_kegiatan' => 'Senam Bersama',
                'tanggal' => '2026-12-21',
                'waktu' => '06:30',
                'lokasi' => 'Lapangan RT',
                'deskripsi' => 'Senam pagi sehat bersama warga RT.',
            ],
        ];

        foreach ($kegiatans as $kegiatan) {
            Kegiatan::updateOrCreate(
                ['nama_kegiatan' => $kegiatan['nama_kegiatan']],
                array_merge($kegiatan, ['user_id' => $keamanan?->id])
            );
        }

        // 8. Fasilitas & Peminjaman Fasilitas RT
        $fasilitasData = [
            ['nama' => 'Kursi Plastik', 'jumlah_total' => 50, 'jumlah_tersedia' => 45],
            ['nama' => 'Meja Lipat', 'jumlah_total' => 10, 'jumlah_tersedia' => 8],
            ['nama' => 'Tenda', 'jumlah_total' => 3, 'jumlah_tersedia' => 1],
            ['nama' => 'Sound System', 'jumlah_total' => 2, 'jumlah_tersedia' => 0],
        ];

        $fasilitasModels = [];
        foreach ($fasilitasData as $f) {
            $fasilitasModels[$f['nama']] = Fasilitas::updateOrCreate(['nama' => $f['nama']], $f);
        }

        if ($wargaUser) {
            PeminjamanFasilitas::updateOrCreate(
                ['user_id' => $wargaUser->id, 'nama_peminjam' => 'Budi Santoso', 'tanggal_pinjam' => '2026-12-15'],
                [
                    'fasilitas_id' => $fasilitasModels['Kursi Plastik']->id,
                    'no_whatsapp' => '081234567890',
                    'jumlah' => 20,
                    'tanggal_kembali' => '2026-12-16',
                    'keperluan' => 'Acara syukuran keluarga.',
                    'status' => 'menunggu',
                ]
            );

            PeminjamanFasilitas::updateOrCreate(
                ['user_id' => $wargaUser->id, 'nama_peminjam' => 'Andi Pratama', 'tanggal_pinjam' => '2026-12-18'],
                [
                    'fasilitas_id' => $fasilitasModels['Meja Lipat']->id,
                    'no_whatsapp' => '081234567892',
                    'jumlah' => 5,
                    'tanggal_kembali' => '2026-12-19',
                    'keperluan' => 'Kegiatan pertemuan warga.',
                    'status' => 'disetujui',
                ]
            );

            PeminjamanFasilitas::updateOrCreate(
                ['user_id' => $wargaUser->id, 'nama_peminjam' => 'Siti Aminah', 'tanggal_pinjam' => '2026-12-20'],
                [
                    'fasilitas_id' => $fasilitasModels['Tenda']->id,
                    'no_whatsapp' => '081234567891',
                    'jumlah' => 1,
                    'tanggal_kembali' => '2026-12-21',
                    'keperluan' => 'Acara keluarga.',
                    'status' => 'ditolak',
                ]
            );
        }

        // 9. Surat Pengantar
        if ($wargaUser) {
            $surats = [
                [
                    'nama_lengkap' => 'Andi Saputra',
                    'nik' => '3273010501950001',
                    'no_whatsapp' => '081234567894',
                    'jenis_surat' => 'Surat Pengantar KTP',
                    'keperluan' => 'Pembuatan KTP baru karena hilang.',
                    'status' => 'Menunggu',
                ],
                [
                    'nama_lengkap' => 'Siti Rahmawati',
                    'nik' => '3273010601960001',
                    'no_whatsapp' => '081234567895',
                    'jenis_surat' => 'Surat Pengantar Kartu Keluarga',
                    'keperluan' => 'Penambahan anggota keluarga baru.',
                    'status' => 'Disetujui',
                ],
                [
                    'nama_lengkap' => 'Budi Santoso',
                    'nik' => '3273010101900001',
                    'no_whatsapp' => '081234567890',
                    'jenis_surat' => 'Surat Keterangan Domisili',
                    'keperluan' => 'Persyaratan administrasi perbankan.',
                    'status' => 'Ditolak',
                ],
                [
                    'nama_lengkap' => 'Rina Amelia',
                    'nik' => '3273010701970001',
                    'no_whatsapp' => '081234567896',
                    'jenis_surat' => 'Surat Keterangan Usaha',
                    'keperluan' => 'Pengajuan izin UMKM kelurahan.',
                    'status' => 'Menunggu',
                ],
            ];

            foreach ($surats as $surat) {
                SuratPengantar::updateOrCreate(
                    [
                        'user_id' => $wargaUser->id,
                        'nama_lengkap' => $surat['nama_lengkap'],
                        'jenis_surat' => $surat['jenis_surat'],
                    ],
                    $surat
                );
            }
        }
    }
}
