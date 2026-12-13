<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Data Warga
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Mengelola data penduduk di lingkungan RT.
                </p>
            </div>

            <a href="{{ route('layanan.data-warga.tambah') }}"
                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                + Tambah Warga
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Total Warga</p>
                <h3 class="text-2xl font-semibold text-gray-800 mt-1">125</h3>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Laki-laki</p>
                <h3 class="text-2xl font-semibold text-blue-600 mt-1">65</h3>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Perempuan</p>
                <h3 class="text-2xl font-semibold text-pink-600 mt-1">60</h3>
            </div>

        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-4">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <h3 class="font-semibold text-gray-800">
                    Daftar Data Warga
                </h3>

                <input type="text"
                    placeholder="Cari nama atau NIK..."
                    class="w-full sm:w-64 rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">No.</th>
                            <th class="px-4 py-3 font-medium">Nama Lengkap</th>
                            <th class="px-4 py-3 font-medium">NIK</th>
                            <th class="px-4 py-3 font-medium">Nomor KK</th>
                            <th class="px-4 py-3 font-medium">Jenis Kelamin</th>
                            <th class="px-4 py-3 font-medium">Tempat Lahir</th>
                            <th class="px-4 py-3 font-medium">Tanggal Lahir</th>
                            <th class="px-4 py-3 font-medium">Nomor HP</th>
                            <th class="px-4 py-3 font-medium">Status Keluarga</th>
                            <th class="px-4 py-3 font-medium">Alamat</th>
                            <th class="px-4 py-3 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">

                        <tr>
                            <td class="px-4 py-3">1</td>
                            <td class="px-4 py-3 font-medium">Budi Santoso</td>
                            <td class="px-4 py-3">3273010101900001</td>
                            <td class="px-4 py-3">3273010101900002</td>
                            <td class="px-4 py-3">Laki-laki</td>
                            <td class="px-4 py-3">Bandung</td>
                            <td class="px-4 py-3">01 Januari 1990</td>
                            <td class="px-4 py-3">081234567890</td>
                            <td class="px-4 py-3">Kepala Keluarga</td>
                            <td class="px-4 py-3">Jl. Melati No. 05</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('layanan.data-warga.edit') }}"
                                        class="text-blue-600 hover:underline">Edit</a>
                                    <button type="button"
                                        class="text-red-600 hover:underline">Hapus</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3">2</td>
                            <td class="px-4 py-3 font-medium">Siti Aminah</td>
                            <td class="px-4 py-3">3273010201920001</td>
                            <td class="px-4 py-3">3273010101900002</td>
                            <td class="px-4 py-3">Perempuan</td>
                            <td class="px-4 py-3">Bandung</td>
                            <td class="px-4 py-3">02 Februari 1992</td>
                            <td class="px-4 py-3">081234567891</td>
                            <td class="px-4 py-3">Istri</td>
                            <td class="px-4 py-3">Jl. Melati No. 05</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('layanan.data-warga.edit') }}"
                                        class="text-blue-600 hover:underline">Edit</a>
                                    <button type="button"
                                        class="text-red-600 hover:underline">Hapus</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3">3</td>
                            <td class="px-4 py-3 font-medium">Andi Pratama</td>
                            <td class="px-4 py-3">3273010301150001</td>
                            <td class="px-4 py-3">3273010301150002</td>
                            <td class="px-4 py-3">Laki-laki</td>
                            <td class="px-4 py-3">Cimahi</td>
                            <td class="px-4 py-3">03 Maret 2015</td>
                            <td class="px-4 py-3">081234567892</td>
                            <td class="px-4 py-3">Anak</td>
                            <td class="px-4 py-3">Jl. Kenanga No. 02</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('layanan.data-warga.edit') }}"
                                        class="text-blue-600 hover:underline">Edit</a>
                                    <button type="button"
                                        class="text-red-600 hover:underline">Hapus</button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-3">4</td>
                            <td class="px-4 py-3 font-medium">Dewi Lestari</td>
                            <td class="px-4 py-3">3273010401980001</td>
                            <td class="px-4 py-3">3273010401980002</td>
                            <td class="px-4 py-3">Perempuan</td>
                            <td class="px-4 py-3">Bandung</td>
                            <td class="px-4 py-3">04 April 1998</td>
                            <td class="px-4 py-3">081234567893</td>
                            <td class="px-4 py-3">Kepala Keluarga</td>
                            <td class="px-4 py-3">Jl. Kenanga No. 03</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('layanan.data-warga.edit') }}"
                                        class="text-blue-600 hover:underline">Edit</a>
                                    <button type="button"
                                        class="text-red-600 hover:underline">Hapus</button>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <p class="text-xs text-gray-500 mt-4">
                Menampilkan 4 dari 125 data warga.
            </p>

        </div>
    </div>
</x-app-layout>