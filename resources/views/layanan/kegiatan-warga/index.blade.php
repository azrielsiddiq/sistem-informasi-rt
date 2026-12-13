<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Kegiatan Warga</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar kegiatan di lingkungan RT.
                </p>
            </div>

            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    Daftar Kegiatan
                </h2>
            </div>

            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-4">
                <h2 class="mb-3 text-sm font-semibold text-gray-700">
                    Filter Kegiatan
                </h2>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm text-gray-600">Bulan</label>
                        <select
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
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
                    </div>

                    <div>
                        <label class="mb-1 block text-sm text-gray-600">Tahun</label>
                        <select
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option>2026</option>
                            <option>2025</option>
                            <option>2024</option>
                        </select>
                    </div>
                </div>
            </div>


            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

                <div class="overflow-hidden rounded-xl border bg-white">
                    <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?w=700" alt="Kerja bakti"
                        class="h-44 w-full object-cover">

                    <div class="p-5">
                        <div class="mb-3">
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs text-blue-600">
                                Akan Datang
                            </span>
                        </div>

                        <h3 class="font-semibold text-gray-800">
                            Kerja Bakti Lingkungan
                        </h3>

                        <p class="mt-2 text-sm text-gray-500">
                            Membersihkan jalan dan selokan di lingkungan RT.
                        </p>

                        <div class="mt-4 border-t pt-3 text-sm text-gray-500">
                            <p>Minggu, 20 Desember 2026</p>
                            <p class="mt-1">07.00 WIB</p>
                            <p class="mt-1">Lingkungan RT</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>