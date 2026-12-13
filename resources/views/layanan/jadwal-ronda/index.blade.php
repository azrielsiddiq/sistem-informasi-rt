<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-5xl mx-auto px-4 py-6 sm:px-6">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Jadwal Ronda
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Daftar jadwal petugas ronda malam lingkungan RT.
                </p>
            </div>

            <div class="bg-blue-600 rounded-2xl p-5 text-white shadow-sm mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-blue-100">Waktu Pelaksanaan</p>
                        <h2 class="text-xl font-bold">22.00 – 04.00 WIB</h2>
                    </div>
                </div>
                <p class="text-sm text-blue-100 mt-4">
                    Mohon hadir sesuai jadwal yang telah ditentukan.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <p class="text-xs text-gray-500">Jumlah Regu</p>
                    <h3 class="text-xl font-bold text-gray-800 mt-2">7 Regu</h3>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <p class="text-xs text-gray-500">Jadwal Ronda</p>
                    <h3 class="text-xl font-bold text-gray-800 mt-2">Setiap Hari</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="p-5 border-b border-gray-100">
                    <h2 class="font-semibold text-gray-800">
                        Daftar Jadwal Ronda
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Jadwal ronda berdasarkan hari.
                    </p>
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">No.</th>
                                <th class="px-5 py-3 font-medium">Hari</th>
                                <th class="px-5 py-3 font-medium">Petugas Ronda</th>
                                <th class="px-5 py-3 font-medium">Wilayah</th>
                                <th class="px-5 py-3 font-medium">Waktu</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            <tr>
                                <td class="px-5 py-4">1</td>
                                <td class="px-5 py-4 font-medium">Senin</td>
                                <td class="px-5 py-4">Andi, Budi, Candra</td>
                                <td class="px-5 py-4">RT 01</td>
                                <td class="px-5 py-4">22.00 – 04.00</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4">2</td>
                                <td class="px-5 py-4 font-medium">Selasa</td>
                                <td class="px-5 py-4">Dedi, Eko, Fajar</td>
                                <td class="px-5 py-4">RT 01</td>
                                <td class="px-5 py-4">22.00 – 04.00</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4">3</td>
                                <td class="px-5 py-4 font-medium">Rabu</td>
                                <td class="px-5 py-4">Gilang, Hendra, Irfan</td>
                                <td class="px-5 py-4">RT 02</td>
                                <td class="px-5 py-4">22.00 – 04.00</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4">4</td>
                                <td class="px-5 py-4 font-medium">Kamis</td>
                                <td class="px-5 py-4">Joko, Kiki, Lukman</td>
                                <td class="px-5 py-4">RT 02</td>
                                <td class="px-5 py-4">22.00 – 04.00</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4">5</td>
                                <td class="px-5 py-4 font-medium">Jumat</td>
                                <td class="px-5 py-4">Maman, Nanda, Oki</td>
                                <td class="px-5 py-4">RT 03</td>
                                <td class="px-5 py-4">22.00 – 04.00</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4">6</td>
                                <td class="px-5 py-4 font-medium">Sabtu</td>
                                <td class="px-5 py-4">Putra, Rudi, Sandi</td>
                                <td class="px-5 py-4">RT 03</td>
                                <td class="px-5 py-4">22.00 – 04.00</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-4">7</td>
                                <td class="px-5 py-4 font-medium">Minggu</td>
                                <td class="px-5 py-4">Tono, Wahyu, Yudi</td>
                                <td class="px-5 py-4">RT 01</td>
                                <td class="px-5 py-4">22.00 – 04.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="sm:hidden divide-y divide-gray-100">

                    <div class="p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-semibold text-gray-800">Senin</h3>
                        </div>
                        <p class="text-sm text-gray-700">Andi, Budi, Candra</p>
                        <p class="text-xs text-gray-400 mt-2">22.00 – 04.00 WIB</p>
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-semibold text-gray-800">Selasa</h3>
                        </div>
                        <p class="text-sm text-gray-700">Dedi, Eko, Fajar</p>
                        <p class="text-xs text-gray-400 mt-2">22.00 – 04.00 WIB</p>
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-semibold text-gray-800">Rabu</h3>
                        </div>
                        <p class="text-sm text-gray-700">Gilang, Hendra, Irfan</p>
                        <p class="text-xs text-gray-400 mt-2">22.00 – 04.00 WIB</p>
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-semibold text-gray-800">Kamis</h3>
                        </div>
                        <p class="text-sm text-gray-700">Joko, Kiki, Lukman</p>
                        <p class="text-xs text-gray-400 mt-2">22.00 – 04.00 WIB</p>
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-semibold text-gray-800">Jumat</h3>
                        </div>
                        <p class="text-sm text-gray-700">Maman, Nanda, Oki</p>
                        <p class="text-xs text-gray-400 mt-2">22.00 – 04.00 WIB</p>
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-semibold text-gray-800">Sabtu</h3>
                        </div>
                        <p class="text-sm text-gray-700">Putra, Rudi, Sandi</p>
                        <p class="text-xs text-gray-400 mt-2">22.00 – 04.00 WIB</p>
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-semibold text-gray-800">Minggu</h3>
                        </div>
                        <p class="text-sm text-gray-700">Tono, Wahyu, Yudi</p>
                        <p class="text-xs text-gray-400 mt-2">22.00 – 04.00 WIB</p>
                    </div>

                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 mt-5">
                <h3 class="text-sm font-semibold text-red-600">
                    *Catatan
                </h3>
                <p class="text-sm text-red-600 mt-2">
                    Diharapkan hadir tepat waktu dan menjalankan
                    tugas ronda sesuai jadwal. Jika berhalangan hadir,
                    silakan berkoordinasi dengan petugas lainnya.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>