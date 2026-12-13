<x-dashboard-layout title="Layanan Warga" description="Akses berbagai layanan lingkungan RT.">

    @php
        $role = Auth::user()->role;
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        {{-- 1. IURAN DAN KAS RT --}}
        @if (in_array($role, ['ketua_rt', 'bendahara', 'warga']))
            <a href="{{ route('layanan.iuran.index') }}"
                class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <span class="text-xl">💰</span>
                </div>

                <h3 class="mt-4 font-semibold text-gray-800">Iuran dan Kas RT</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Melihat dan mengelola informasi iuran serta kas lingkungan RT.
                </p>

                <div class="mt-4 text-sm font-medium text-blue-600">
                    Lihat layanan →
                </div>
            </a>
        @endif


        {{-- 2. INFORMASI DAN PENGUMUMAN --}}
        @if (in_array($role, ['ketua_rt', 'sekretaris', 'warga']))
            <a href="{{ route('layanan.informasi.index') }}"
                class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <span class="text-xl">📢</span>
                </div>

                <h3 class="mt-4 font-semibold text-gray-800">
                    Informasi dan Pengumuman
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Melihat dan mengelola informasi serta pengumuman RT.
                </p>

                <div class="mt-4 text-sm font-medium text-blue-600">
                    Lihat informasi →
                </div>
            </a>
        @endif


        {{-- 3. JADWAL RONDA --}}
        @if (in_array($role, ['ketua_rt', 'seksi_keamanan', 'seksi_kegiatan_humas', 'warga']))

            @if (in_array($role, ['ketua_rt', 'seksi_keamanan', 'seksi_kegiatan_humas']))
                <a href="{{ route('seksi-keamanan.jadwal-ronda.index') }}"
                    class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <span class="text-xl">🛡️</span>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">Jadwal Ronda</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Mengatur dan mengelola jadwal ronda warga.
                    </p>

                    <div class="mt-4 text-sm font-medium text-blue-600">
                        Kelola jadwal →
                    </div>
                </a>
            @else
                <a href="{{ route('layanan.jadwal-ronda.index') }}"
                    class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <span class="text-xl">🛡️</span>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">Jadwal Ronda</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Melihat jadwal petugas ronda lingkungan.
                    </p>

                    <div class="mt-4 text-sm font-medium text-blue-600">
                        Lihat jadwal →
                    </div>
                </a>
            @endif

        @endif


        {{-- 4. PENGADUAN LINGKUNGAN --}}
        @if (in_array($role, ['ketua_rt', 'seksi_keamanan', 'seksi_kegiatan_humas', 'warga']))

            @if (in_array($role, ['ketua_rt', 'seksi_keamanan', 'seksi_kegiatan_humas']))
                <a href="{{ route('seksi-keamanan.pengaduan.index') }}"
                    class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <span class="text-xl">📩</span>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">Pengaduan Lingkungan</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Melihat dan menindaklanjuti pengaduan warga.
                    </p>

                    <div class="mt-4 text-sm font-medium text-blue-600">
                        Kelola pengaduan →
                    </div>
                </a>
            @else
                <a href="{{ route('layanan.pengaduan.index') }}"
                    class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <span class="text-xl">📩</span>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">Pengaduan Lingkungan</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Menyampaikan pengaduan terkait permasalahan lingkungan.
                    </p>

                    <div class="mt-4 text-sm font-medium text-blue-600">
                        Buat pengaduan →
                    </div>
                </a>
            @endif

        @endif


        {{-- 5. DIREKTORI UMKM --}}
        @if (in_array($role, ['ketua_rt', 'seksi_keamanan', 'seksi_kegiatan_humas', 'warga', 'pelaku_umkm']))
            <a href="{{ route('layanan.direktori-umkm.index') }}"
                class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-yellow-50 text-yellow-600">
                    <span class="text-xl">🏪</span>
                </div>

                <h3 class="mt-4 font-semibold text-gray-800">Direktori UMKM</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Melihat dan mengelola informasi usaha warga.
                </p>

                <div class="mt-4 text-sm font-medium text-blue-600">
                    Lihat UMKM →
                </div>
            </a>
        @endif

        {{-- JUALAN SAYA --}}
        @if (Auth::user()->role == 'pelaku_umkm')
            <a href="{{ route('pelaku-umkm.usaha.index') }}"
                class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-yellow-50 text-yellow-600">
                    <span class="text-xl">🛍️</span>
                </div>

                <h3 class="mt-4 font-semibold text-gray-800">Jualan Saya</h3>

                <p class="mt-2 text-sm text-gray-500">
                    Mengelola informasi usaha dan produk yang dijual.
                </p>

                <div class="mt-4 text-sm font-medium text-blue-600">
                    Kelola jualan →
                </div>
            </a>
        @endif


        {{-- 6. DATA WARGA --}}
        @if (in_array($role, ['ketua_rt', 'sekretaris']))
            <a href="{{ route('layanan.data-warga.index') }}"
                class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <span class="text-xl">👥</span>
                </div>

                <h3 class="mt-4 font-semibold text-gray-800">Data Warga</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Mengelola data warga yang terdaftar di lingkungan RT.
                </p>

                <div class="mt-4 text-sm font-medium text-blue-600">
                    Kelola data →
                </div>
            </a>
        @endif


        {{-- 7. KEGIATAN WARGA --}}
        @if (in_array($role, ['ketua_rt', 'seksi_keamanan', 'seksi_kegiatan_humas', 'warga']))

            @if (in_array($role, ['ketua_rt', 'seksi_keamanan', 'seksi_kegiatan_humas']))
                <a href="{{ route('seksi-keamanan.kegiatan.index') }}"
                    class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-pink-50 text-pink-600">
                        <span class="text-xl">🎉</span>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">Kelola Kegiatan</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Menambahkan dan mengelola kegiatan warga.
                    </p>

                    <div class="mt-4 text-sm font-medium text-blue-600">
                        Kelola kegiatan →
                    </div>
                </a>
            @else
                <a href="{{ route('layanan.kegiatan.index') }}"
                    class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-pink-50 text-pink-600">
                        <span class="text-xl">🎉</span>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">Kegiatan Warga</h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Melihat informasi kegiatan dan acara warga.
                    </p>

                    <div class="mt-4 text-sm font-medium text-blue-600">
                        Lihat kegiatan →
                    </div>
                </a>
            @endif

        @endif

        {{-- 8. PEMINJAMAN FASILITAS RT --}}

        {{-- Untuk Warga --}}
        @if ($role === 'warga')
            <a href="{{ route('layanan.peminjaman-fasilitas.index') }}"
                class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                    <span class="text-xl">🏠</span>
                </div>

                <h3 class="mt-4 font-semibold text-gray-800">Peminjaman Fasilitas RT</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Lihat fasilitas dan ajukan peminjaman.
                </p>

                <div class="mt-4 text-sm font-medium text-blue-600">
                    Ajukan Peminjaman →
                </div>
            </a>
        @endif

        {{-- Untuk Ketua RT, Seksi Kegiatan/Humas, dan Seksi Keamanan --}}
        @if (in_array($role, ['ketua_rt', 'seksi_kegiatan_humas', 'seksi_keamanan']))
            <a href="{{ route('layanan.peminjaman-fasilitas.pengelolaan') }}"
                class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                    <span class="text-xl">🏠</span>
                </div>

                <h3 class="mt-4 font-semibold text-gray-800">Pengelolaan Peminjaman</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Pantau dan kelola pengajuan peminjaman fasilitas RT.
                </p>

                <div class="mt-4 text-sm font-medium text-blue-600">
                    Lihat Pengajuan →
                </div>
            </a>
        @endif

        {{-- 9. SURAT PENGANTAR --}}
        @if (in_array($role, ['ketua_rt', 'sekretaris', 'warga']))

            {{-- KETUA RT DAN SEKRETARIS --}}
            @if (in_array($role, ['ketua_rt', 'sekretaris']))
                <a href="{{ route('ketua-rt.surat-pengantar.index') }}"
                    class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                        <span class="text-xl">📄</span>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">
                        Layanan Surat Pengantar
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Menerima dan memeriksa pengajuan surat dari warga.
                    </p>

                    <div class="mt-4 text-sm font-medium text-blue-600">
                        Kelola pengajuan →
                    </div>
                </a>

                {{-- WARGA --}}
            @else
                <a href="{{ route('layanan.surat-pengantar.index') }}"
                    class="group bg-white p-5 rounded-xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition">

                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                        <span class="text-xl">📄</span>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-800">
                        Layanan Surat Pengantar
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Mengajukan permohonan surat pengantar.
                    </p>

                    <div class="mt-4 text-sm font-medium text-blue-600">
                        Ajukan surat →
                    </div>
                </a>
            @endif

        @endif

    </div>

</x-dashboard-layout>