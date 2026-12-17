<x-dashboard-layout title="Dashboard Ketua RT" description="Kelola data warga dan pantau pelayanan lingkungan RT.">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Total Warga</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">
                {{ $totalWarga ?? 0 }}
            </h3>
            <p class="mt-2 text-xs text-gray-400">Jumlah warga terdaftar</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Pengajuan Surat</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">
                {{ $totalPengajuan ?? 0 }}
            </h3>
            <p class="mt-2 text-xs text-gray-400">Seluruh pengajuan warga</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Surat Diproses</p>
            <h3 class="mt-2 text-3xl font-bold text-blue-600">
                {{ $suratDiproses ?? 0 }}
            </h3>
            <p class="mt-2 text-xs text-gray-400">Menunggu penyelesaian</p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Informasi RT</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">
                {{ $totalInformasi ?? 0 }}
            </h3>
            <p class="mt-2 text-xs text-gray-400">Informasi yang diterbitkan</p>
        </div>

    </div>

    <div class="mt-8">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Menu Pengelolaan
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <a href="{{ route('layanan.data-warga.index') }}" class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition hover:shadow-md">
                <h3 class="font-semibold text-gray-800">Data Warga</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Melihat dan mengelola data warga RT.
                </p>
            </a>

            <a href="{{ route('ketua-rt.surat-pengantar.index') }}" class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition hover:shadow-md">
                <h3 class="font-semibold text-gray-800">Pengajuan Surat</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Memantau pengajuan surat dari warga.
                </p>
            </a>

            <a href="{{ route('layanan.informasi.index') }}" class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition hover:shadow-md">
                <h3 class="font-semibold text-gray-800">Informasi RT</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Mengelola informasi dan pengumuman RT.
                </p>
            </a>

        </div>
    </div>

    <div class="mt-8 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
        <h2 class="text-lg font-semibold text-gray-800">
            Aktivitas Terbaru
        </h2>

        <div class="mt-4 divide-y divide-gray-100">
            @forelse ($aktivitasTerbaru ?? [] as $aktivitas)
                <div class="py-3">
                    <p class="text-sm font-medium text-gray-800">
                        {{ $aktivitas->judul ?? ($aktivitas->nama ?? 'Aktivitas baru') }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        {{ $aktivitas->created_at?->diffForHumans() ?? '-' }}
                    </p>
                </div>
            @empty
                <p class="py-4 text-sm text-gray-500">
                    Belum ada aktivitas terbaru.
                </p>
            @endforelse
        </div>
    </div>
</x-dashboard-layout>