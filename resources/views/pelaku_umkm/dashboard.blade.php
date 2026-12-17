<x-dashboard-layout
    title="Dashboard Pelaku UMKM"
    description="Selamat datang di halaman pengelolaan UMKM.">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white p-5 rounded-xl border border-gray-200">
            <p class="text-sm text-gray-500">Produk Terdaftar</p>
            <h3 class="text-2xl font-semibold text-gray-800 mt-2">{{ $totalProduk ?? 0 }}</h3>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200">
            <p class="text-sm text-gray-500">Informasi Usaha</p>
            <h3 class="text-lg font-semibold text-gray-800 mt-2">
                Jualan Saya
            </h3>
        </div>

    </div>

    {{-- Menu Jualan --}}
    <div class="mt-6 bg-white border border-gray-200 rounded-xl p-5">

        <h3 class="font-semibold text-gray-800">
            Jualan Saya
        </h3>

        <p class="text-sm text-gray-500 mt-1">
            Kelola informasi usaha dan produk yang dijual.
        </p>

        <a href="{{ route('pelaku-umkm.usaha.index') }}"
            class="inline-flex items-center mt-4 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
            Kelola Jualan →
        </a>

    </div>

</x-dashboard-layout>