<x-dashboard-layout
    title="Dashboard Bendahara"
    description="Kelola dan pantau iuran serta kas lingkungan RT."
>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Total Dana Terkumpul</p>
            <h3 class="mt-2 text-2xl font-bold text-blue-600">
                Rp{{ number_format($totalDanaTerkumpul ?? 0, 0, ',', '.') }}
            </h3>
            <p class="mt-2 text-xs text-gray-400">
                Periode {{ $periodeTerbaru ?? '-' }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
            <p class="text-sm text-gray-500">Iuran Per Bulan</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800">
                Rp{{ number_format($iuranPerBulan ?? 25000, 0, ',', '.') }}
            </h3>
            <p class="mt-2 text-xs text-gray-400">
                Per kepala keluarga
            </p>
        </div>

    </div>

    <div class="mt-6 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
        <h2 class="font-semibold text-gray-800">
            Pengelolaan Iuran
        </h2>

        <p class="mt-2 text-sm text-gray-500">
            Kelola data iuran dan pantau dana yang terkumpul setiap bulan.
        </p>

        <a href="{{ route('layanan.iuran.index') }}"
            class="inline-flex items-center mt-4 px-4 py-2.5
            bg-blue-600 text-white text-sm font-medium rounded-lg
            hover:bg-blue-700 transition">
            Kelola Iuran →
        </a>
    </div>

</x-dashboard-layout>