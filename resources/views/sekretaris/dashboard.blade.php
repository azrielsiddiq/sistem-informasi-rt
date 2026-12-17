<x-dashboard-layout
    title="Dashboard Sekretaris"
    description="Kelola administrasi dan dokumentasi kegiatan RT.">
    
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Surat Masuk</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $suratMasuk ?? 0 }}</h3>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Surat Keluar</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $suratKeluar ?? 0 }}</h3>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Arsip Dokumen</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $arsipDokumen ?? 0 }}</h3>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Agenda Kegiatan</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $agendaKegiatan ?? 0 }}</h3>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">Administrasi RT</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Surat Masuk</h3>
                <p class="mt-2 text-sm text-gray-500">Daftar surat yang diterima RT.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Surat Keluar</h3>
                <p class="mt-2 text-sm text-gray-500">Pengelolaan surat keluar RT.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Arsip Dokumen</h3>
                <p class="mt-2 text-sm text-gray-500">Penyimpanan dokumen administrasi.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Agenda Kegiatan</h3>
                <p class="mt-2 text-sm text-gray-500">Jadwal kegiatan dan rapat RT.</p>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
                <h3 class="font-semibold text-gray-800">Data Administrasi</h3>
                <p class="mt-2 text-sm text-gray-500">Informasi administrasi lingkungan.</p>
            </div>
        </div>
    </div>

    <div class="mt-8 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
        <h2 class="text-lg font-semibold text-gray-800">Agenda Terbaru</h2>
        @if (($agendaTerbaru ?? collect())->isNotEmpty())
            <div class="mt-4 divide-y divide-gray-100">
                @foreach ($agendaTerbaru as $agenda)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $agenda->nama_kegiatan }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $agenda->lokasi }} · {{ $agenda->waktu }} WIB</p>
                        </div>
                        <span class="text-xs text-gray-500">{{ $agenda->tanggal?->translatedFormat('d M Y') }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-4 rounded-lg border border-dashed border-gray-300 p-8 text-center">
                <p class="text-sm text-gray-500">Belum ada agenda kegiatan.</p>
            </div>
        @endif
    </div>
</x-dashboard-layout>