<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    Pengaduan Warga
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Lihat dan tindak lanjuti pengaduan dari warga.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Total Pengaduan</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">12</h3>
                    <p class="text-xs text-gray-400 mt-1">Seluruh pengaduan warga</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Pengaduan Baru</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">4</h3>
                    <p class="text-xs text-gray-400 mt-1">Belum ditangani</p>
                </div>

            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100">

                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">
                        Daftar Pengaduan
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Pengaduan yang dikirim oleh warga.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 font-medium">No</th>
                                <th class="px-5 py-3 font-medium">Nama Pelapor</th>
                                <th class="px-5 py-3 font-medium">Pengaduan</th>
                                <th class="px-5 py-3 font-medium">Tanggal</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700">

                            <tr>
                                <td class="px-5 py-4">1</td>
                                <td class="px-5 py-4">Budi Santoso</td>
                                <td class="px-5 py-4">Lampu jalan mati</td>
                                <td class="px-5 py-4">10 Des 2026</td>
                                <td class="px-5 py-4">
                                    <span
                                        class="px-2.5 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                                        Baru
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <a href="{{ route('seksi-keamanan.pengaduan.detail') }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td class="px-5 py-4">2</td>
                                <td class="px-5 py-4">Andi Pratama</td>
                                <td class="px-5 py-4">Kehilangan helm</td>
                                <td class="px-5 py-4">09 Des 2026</td>
                                <td class="px-5 py-4">
                                    <span
                                        class="px-2.5 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                        Selesai
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <a href="{{ route('seksi-keamanan.pengaduan.detail') }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td class="px-5 py-4">3</td>
                                <td class="px-5 py-4">Dedi Saputra</td>
                                <td class="px-5 py-4">Keributan malam hari</td>
                                <td class="px-5 py-4">08 Des 2026</td>
                                <td class="px-5 py-4">
                                    <span
                                        class="px-2.5 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                                        Baru
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <a href="{{ route('seksi-keamanan.pengaduan.detail') }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Pengaduan ditangani oleh Seksi Keamanan sesuai laporan warga.
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>