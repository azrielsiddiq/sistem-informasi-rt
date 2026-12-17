<x-dashboard-layout
    title="Dashboard Seksi Kegiatan Humas"
    description="Kelola kegiatan, komunikasi, dan informasi lingkungan RT.">

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Total Kegiatan</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalKegiatan ?? 0 }}</h3>
            <p class="mt-2 text-xs text-gray-400">Seluruh kegiatan RT</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Kegiatan Mendatang</p>
            <h3 class="mt-2 text-3xl font-bold text-blue-600">{{ $kegiatanMendatang ?? 0 }}</h3>
            <p class="mt-2 text-xs text-gray-400">Kegiatan yang akan datang</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Informasi Diterbitkan</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalInformasi ?? 0 }}</h3>
            <p class="mt-2 text-xs text-gray-400">Informasi untuk warga</p>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">Pengelolaan Kegiatan dan Humas</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Data Kegiatan</h3>
                <p class="mt-2 text-sm text-gray-500">Daftar kegiatan yang diselenggarakan RT.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Jadwal Kegiatan</h3>
                <p class="mt-2 text-sm text-gray-500">Pengaturan jadwal kegiatan warga.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Informasi dan Pengumuman</h3>
                <p class="mt-2 text-sm text-gray-500">Informasi untuk disampaikan kepada warga.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Dokumentasi Kegiatan</h3>
                <p class="mt-2 text-sm text-gray-500">Dokumentasi foto kegiatan lingkungan.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Data Partisipasi</h3>
                <p class="mt-2 text-sm text-gray-500">Informasi partisipasi warga dalam kegiatan.</p>
            </div>
        </div>
    </div>

    <div class="mt-8 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
        <h2 class="text-lg font-semibold text-gray-800">Kegiatan Terbaru</h2>
        @if (($kegiatanTerbaru ?? collect())->isNotEmpty())
            <div class="mt-4 divide-y divide-gray-100">
                @foreach ($kegiatanTerbaru as $kegiatan)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $kegiatan->nama_kegiatan }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $kegiatan->lokasi }} · {{ $kegiatan->waktu }} WIB</p>
                        </div>
                        <span class="text-xs text-gray-500">{{ $kegiatan->tanggal?->translatedFormat('d M Y') }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-4 rounded-lg border border-dashed border-gray-300 p-8 text-center">
                <p class="text-sm text-gray-500">Belum ada kegiatan yang ditampilkan.</p>
            </div>
        @endif
    </div>
</x-dashboard-layout>