<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 pb-24 md:pb-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-xl font-bold text-gray-800">
                    Pengelolaan Surat Pengantar
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola dan periksa pengajuan surat pengantar dari warga.
                </p>
            </div>

            <div class="mb-6 grid grid-cols-2 gap-3 md:grid-cols-4">

                <div class="rounded-lg border bg-white p-4">
                    <p class="text-sm text-gray-500">Total Pengajuan</p>
                    <h2 class="mt-2 text-2xl font-bold text-gray-800">12</h2>
                </div>

                <div class="rounded-lg border bg-white p-4">
                    <p class="text-sm text-gray-500">Menunggu</p>
                    <h2 class="mt-2 text-2xl font-bold text-yellow-600">4</h2>
                </div>

                <div class="rounded-lg border bg-white p-4">
                    <p class="text-sm text-gray-500">Disetujui</p>
                    <h2 class="mt-2 text-2xl font-bold text-green-600">6</h2>
                </div>

                <div class="rounded-lg border bg-white p-4">
                    <p class="text-sm text-gray-500">Ditolak</p>
                    <h2 class="mt-2 text-2xl font-bold text-red-600">2</h2>
                </div>

            </div>

            <div class="overflow-hidden rounded-lg border bg-white">

                <div class="border-b p-4">
                    <h2 class="font-semibold text-gray-800">
                        Daftar Pengajuan Surat
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Pengajuan surat yang dikirim oleh warga.
                    </p>
                </div>

                <div class="divide-y">

                    <div class="p-4">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Andi Saputra
                                </h3>
                                <p class="mt-1 text-sm text-gray-600">
                                    Surat Pengantar KTP
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    10 Desember 2026
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                    Menunggu
                                </span>
                                <button type="button"
                                    class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                                    Periksa
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Siti Rahmawati
                                </h3>
                                <p class="mt-1 text-sm text-gray-600">
                                    Surat Pengantar Kartu Keluarga
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    11 Desember 2026
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Disetujui
                                </span>
                                <button type="button"
                                    class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    Lihat
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Budi Santoso
                                </h3>
                                <p class="mt-1 text-sm text-gray-600">
                                    Surat Keterangan Domisili
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    12 Desember 2026
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                    Ditolak
                                </span>
                                <button type="button"
                                    class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    Lihat
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Rina Amelia
                                </h3>
                                <p class="mt-1 text-sm text-gray-600">
                                    Surat Keterangan Usaha
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    12 Desember 2026
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                    Menunggu
                                </span>
                                <button type="button"
                                    class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                                    Periksa
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <p class="mt-4 text-xs text-gray-500">
                Data di atas merupakan contoh tampilan pengajuan surat pengantar.
            </p>

        </div>
    </div>
</x-app-layout>