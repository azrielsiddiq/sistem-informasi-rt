<x-dashboard-layout
    title="Dashboard Seksi Keamanan"
    description="Pantau keamanan dan ketertiban lingkungan RT."
    >
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Jadwal Ronda</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalJadwalRonda ?? 0 }}</h3>
            <p class="mt-2 text-xs text-gray-400">Jadwal yang tersedia</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Laporan Keamanan</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalLaporanKeamanan ?? 0 }}</h3>
            <p class="mt-2 text-xs text-gray-400">Jumlah laporan</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Kegiatan Keamanan</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $totalKegiatan ?? 0 }}</h3>
            <p class="mt-2 text-xs text-gray-400">Kegiatan lingkungan</p>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">Pengelolaan Keamanan</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Jadwal Ronda</h3>
                <p class="mt-2 text-sm text-gray-500">Pengaturan jadwal ronda warga.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Laporan Keamanan</h3>
                <p class="mt-2 text-sm text-gray-500">Daftar laporan keamanan lingkungan.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Jadwal Petugas</h3>
                <p class="mt-2 text-sm text-gray-500">Pembagian tugas keamanan warga.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Data Kejadian</h3>
                <p class="mt-2 text-sm text-gray-500">Dokumentasi kejadian di lingkungan RT.</p>
            </div>
        </div>
    </div>

    <div class="mt-8 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
        <h2 class="text-lg font-semibold text-gray-800">Jadwal Ronda Terdekat</h2>
        @if (($jadwalTerdekat ?? collect())->isNotEmpty())
            <div class="mt-4 divide-y divide-gray-100">
                @foreach ($jadwalTerdekat as $jadwal)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $jadwal->hari }} ({{ $jadwal->wilayah }})</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $jadwal->anggota }}</p>
                        </div>
                        <span class="text-xs text-gray-500">{{ $jadwal->waktu }} WIB</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-4 rounded-lg border border-dashed border-gray-300 p-8 text-center">
                <p class="text-sm text-gray-500">Belum ada jadwal ronda.</p>
            </div>
        @endif
    </div>
</x-dashboard-layout>