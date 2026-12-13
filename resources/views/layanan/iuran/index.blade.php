<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-5xl mx-auto px-4 py-6 sm:px-6">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Iuran Warga
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi dan transparansi dana iuran lingkungan RT.
                </p>
                <br>
                @if (Auth::user()->role === 'bendahara')
                    <a href="{{ route('layanan.iuran.tambah') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5
            bg-blue-600 text-white text-sm font-medium rounded-xl
            hover:bg-blue-700 transition">
                        <span>+</span>
                        Tambah Iuran
                    </a>
                @endif
            </div>

            <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-sm mb-5">
                <p class="text-sm text-blue-100">
                    Total Dana Terkumpul
                </p>

                <h2 class="text-3xl font-bold mt-2">
                    Rp1.000.000
                </h2>

                <p class="text-sm text-blue-100 mt-3">
                    Periode Desember 2026
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <p class="text-xs text-gray-500">
                        Iuran Per Bulan
                    </p>
                    <h3 class="text-xl font-bold text-gray-800 mt-2">
                        Rp25.000
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">
                        Per kepala keluarga
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <p class="text-xs text-gray-500">
                        Jumlah Kepala Keluarga
                    </p>
                    <h3 class="text-xl font-bold text-gray-800 mt-2">
                        50 KK
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">
                        Warga terdaftar
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-5">

                <div class="p-5 border-b border-gray-100">
                    <h2 class="font-semibold text-gray-800">
                        Riwayat Dana Iuran
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Total dana yang terkumpul setiap bulan.
                    </p>
                </div>

                <div class="p-5 flex flex-col sm:flex-row gap-3">
                    <select
                        class="w-full sm:w-1/2 rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option>Semua Bulan</option>
                        <option>Januari</option>
                        <option>Februari</option>
                        <option>Maret</option>
                        <option>April</option>
                        <option>Mei</option>
                        <option>Juni</option>
                        <option>Juli</option>
                        <option>Agustus</option>
                        <option>September</option>
                        <option>Oktober</option>
                        <option>November</option>
                        <option>Desember</option>
                    </select>

                    <select
                        class="w-full sm:w-1/2 rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option>2026</option>
                        <option>2025</option>
                        <option>2024</option>
                    </select>
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">No.</th>
                                <th class="px-5 py-3 font-medium">Bulan</th>
                                <th class="px-5 py-3 font-medium">Tahun</th>
                                <th class="px-5 py-3 font-medium">Dana Terkumpul</th>

                                @if (Auth::user()->role === 'bendahara')
                                    <th class="px-5 py-3 font-medium text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            <tr>
                                <td class="px-5 py-4">1</td>
                                <td class="px-5 py-4 font-medium">Desember</td>
                                <td class="px-5 py-4">2026</td>
                                <td class="px-5 py-4 font-semibold text-blue-600">Rp1.000.000</td>

                                @if (Auth::user()->role === 'bendahara')
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('layanan.iuran.edit') }}"
                                            class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                            Edit
                                        </a>
                                    </td>
                                @endif
                            </tr>

                            <tr>
                                <td class="px-5 py-4">2</td>
                                <td class="px-5 py-4 font-medium">November</td>
                                <td class="px-5 py-4">2026</td>
                                <td class="px-5 py-4 font-semibold text-blue-600">Rp950.000</td>

                                @if (Auth::user()->role === 'bendahara')
                                    <td class="px-5 py-4 text-right">
                                        <a href="#"
                                            class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                            Edit
                                        </a>
                                    </td>
                                @endif
                            </tr>

                            <tr>
                                <td class="px-5 py-4">3</td>
                                <td class="px-5 py-4 font-medium">Oktober</td>
                                <td class="px-5 py-4">2026</td>
                                <td class="px-5 py-4 font-semibold text-blue-600">Rp1.025.000</td>

                                @if (Auth::user()->role === 'bendahara')
                                    <td class="px-5 py-4 text-right">
                                        <a href="#"
                                            class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                            Edit
                                        </a>
                                    </td>
                                @endif
                            </tr>

                            <tr>
                                <td class="px-5 py-4">4</td>
                                <td class="px-5 py-4 font-medium">September</td>
                                <td class="px-5 py-4">2026</td>
                                <td class="px-5 py-4 font-semibold text-blue-600">Rp900.000</td>

                                @if (Auth::user()->role === 'bendahara')
                                    <td class="px-5 py-4 text-right">
                                        <a href="#"
                                            class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                            Edit
                                        </a>
                                    </td>
                                @endif
                            </tr>

                            <tr>
                                <td class="px-5 py-4">5</td>
                                <td class="px-5 py-4 font-medium">Agustus</td>
                                <td class="px-5 py-4">2026</td>
                                <td class="px-5 py-4 font-semibold text-blue-600">Rp1.050.000</td>

                                @if (Auth::user()->role === 'bendahara')
                                    <td class="px-5 py-4 text-right">
                                        <a href="#"
                                            class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                            Edit
                                        </a>
                                    </td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="sm:hidden divide-y divide-gray-100">

                    <div class="p-4 flex justify-between items-center gap-3">
                        <div>
                            <p class="font-medium text-gray-800">Desember 2026</p>
                            <p class="text-xs text-gray-400 mt-1">Dana terkumpul</p>
                            <p class="font-semibold text-blue-600 mt-1">Rp1.000.000</p>
                        </div>

                        @if (Auth::user()->role === 'bendahara')
                            <a href="{{ route('layanan.iuran.edit') }}"
                                class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg">
                                Edit
                            </a>
                        @endif
                    </div>

                    <div class="p-4 flex justify-between items-center gap-3">
                        <div>
                            <p class="font-medium text-gray-800">November 2026</p>
                            <p class="text-xs text-gray-400 mt-1">Dana terkumpul</p>
                            <p class="font-semibold text-blue-600 mt-1">Rp950.000</p>
                        </div>

                        @if (Auth::user()->role === 'bendahara')
                            <a href="#"
                                class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg">
                                Edit
                            </a>
                        @endif
                    </div>

                    <div class="p-4 flex justify-between items-center gap-3">
                        <div>
                            <p class="font-medium text-gray-800">Oktober 2026</p>
                            <p class="text-xs text-gray-400 mt-1">Dana terkumpul</p>
                            <p class="font-semibold text-blue-600 mt-1">Rp1.025.000</p>
                        </div>

                        @if (Auth::user()->role === 'bendahara')
                            <a href="#"
                                class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg">
                                Edit
                            </a>
                        @endif
                    </div>

                    <div class="p-4 flex justify-between items-center gap-3">
                        <div>
                            <p class="font-medium text-gray-800">September 2026</p>
                            <p class="text-xs text-gray-400 mt-1">Dana terkumpul</p>
                            <p class="font-semibold text-blue-600 mt-1">Rp900.000</p>
                        </div>

                        @if (Auth::user()->role === 'bendahara')
                            <a href="#"
                                class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg">
                                Edit
                            </a>
                        @endif
                    </div>

                    <div class="p-4 flex justify-between items-center gap-3">
                        <div>
                            <p class="font-medium text-gray-800">Agustus 2026</p>
                            <p class="text-xs text-gray-400 mt-1">Dana terkumpul</p>
                            <p class="font-semibold text-blue-600 mt-1">Rp1.050.000</p>
                        </div>

                        @if (Auth::user()->role === 'bendahara')
                            <a href="#"
                                class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg">
                                Edit
                            </a>
                        @endif
                    </div>

                </div>


            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-semibold text-gray-800 mb-4">
                    Informasi Pembayaran
                </h2>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            Jadwal Pembayaran
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Tanggal 1–10 setiap bulan.
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            Metode Pembayaran
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Pembayaran tunai kepada bendahara RT.
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            Penggunaan Dana
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Untuk kebutuhan kebersihan, keamanan,
                            dan kegiatan lingkungan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>