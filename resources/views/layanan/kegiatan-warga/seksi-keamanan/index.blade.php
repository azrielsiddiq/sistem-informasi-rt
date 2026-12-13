<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Kelola Kegiatan Warga
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Daftar kegiatan yang akan diinformasikan kepada warga.
                </p>
            </div>

            <a href="{{ route('seksi-keamanan.kegiatan.tambah') }}"
                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                + Tambah Kegiatan
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Total Kegiatan</p>
                <h3 class="text-2xl font-semibold text-gray-800 mt-1">8</h3>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Kegiatan Mendatang</p>
                <h3 class="text-2xl font-semibold text-blue-600 mt-1">3</h3>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <h3 class="font-semibold text-gray-800 mb-4">
                Daftar Kegiatan
            </h3>

            <div class="space-y-4">

                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <h4 class="font-medium text-gray-800">
                                Kerja Bakti Lingkungan
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Minggu, 14 Desember 2026
                            </p>
                            <p class="text-sm text-gray-500">
                                Pukul 07.00 WIB
                            </p>
                            <p class="text-sm text-gray-500">
                                Lokasi: Lingkungan RT 05
                            </p>
                        </div>

                        <span class="w-fit text-xs px-3 py-1 rounded-full bg-blue-100 text-blue-700">
                            Mendatang
                        </span>
                    </div>

                    <div class="flex gap-4 mt-4 pt-3 border-t border-gray-100">
                        <a href="{{ route('seksi-keamanan.kegiatan.edit') }}"
                            class="text-sm text-blue-600 hover:underline">
                            Edit
                        </a>

                        <button type="button" class="text-sm text-red-600 hover:underline">
                            Hapus
                        </button>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <h4 class="font-medium text-gray-800">
                                Rapat Warga
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Sabtu, 06 Desember 2026
                            </p>
                            <p class="text-sm text-gray-500">
                                Pukul 19.30 WIB
                            </p>
                            <p class="text-sm text-gray-500">
                                Lokasi: Balai RT
                            </p>
                        </div>

                        <span class="w-fit text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-600">
                            Selesai
                        </span>
                    </div>

                    <div class="flex gap-4 mt-4 pt-3 border-t border-gray-100">
                        <a href="{{ route('seksi-keamanan.kegiatan.edit') }}"
                            class="text-sm text-blue-600 hover:underline">
                            Edit
                        </a>

                        <button type="button" class="text-sm text-red-600 hover:underline">
                            Hapus
                        </button>
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <h4 class="font-medium text-gray-800">
                                Senam Bersama
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Minggu, 21 Desember 2026
                            </p>
                            <p class="text-sm text-gray-500">
                                Pukul 06.30 WIB
                            </p>
                            <p class="text-sm text-gray-500">
                                Lokasi: Lapangan RT
                            </p>
                        </div>

                        <span class="w-fit text-xs px-3 py-1 rounded-full bg-blue-100 text-blue-700">
                            Mendatang
                        </span>
                    </div>

                    <div class="flex gap-4 mt-4 pt-3 border-t border-gray-100">
                        <a href="{{ route('seksi-keamanan.kegiatan.edit') }}"
                            class="text-sm text-blue-600 hover:underline">
                            Edit
                        </a>

                        <button type="button" class="text-sm text-red-600 hover:underline">
                            Hapus
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
