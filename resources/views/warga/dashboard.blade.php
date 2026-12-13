<x-dashboard-layout title="Dashboard Warga" description="Informasi dan layanan administrasi warga.">

    <div class="bg-gradient-to-r from-blue-700 to-blue-500 rounded-2xl p-6 md:p-8 text-white shadow-sm mb-8">

        <div class="flex items-center justify-between gap-4">

            <div>
                <p class="text-blue-100 text-sm mb-2">
                    Selamat datang kembali,
                </p>

                <h3 class="text-2xl md:text-3xl font-bold">
                    {{ Auth::user()->name }}
                </h3>

                <p class="text-blue-100 text-sm mt-2">
                    Kelola administrasi dan pelayanan warga
                    melalui satu sistem.
                </p>
            </div>

            <div class="bg-white/15 rounded-xl p-4 hidden sm:block">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6" />
                </svg>
            </div>

        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <h3 class="font-bold text-gray-800">
                Pengajuan Surat
            </h3>

            <p class="text-sm text-gray-500 mt-2">
                Ajukan surat administrasi secara online.
            </p>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <h3 class="font-bold text-gray-800">
                Informasi RT
            </h3>

            <p class="text-sm text-gray-500 mt-2">
                Lihat pengumuman dan informasi lingkungan.
            </p>
        </div>

    </div>

</x-dashboard-layout>