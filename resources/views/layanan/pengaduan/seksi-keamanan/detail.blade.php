<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    Detail Pengaduan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi lengkap pengaduan warga.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 sm:p-6">

                <div class="mb-5">
                    <h3 class="font-semibold text-gray-800 mb-4">
                        Informasi Pelapor
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500 mb-1">Nama Pelapor</p>
                            <p class="font-medium text-gray-800">Budi Santoso</p>
                        </div>

                        <div>
                            <p class="text-gray-500 mb-1">Tanggal Pengaduan</p>
                            <p class="font-medium text-gray-800">10 Desember 2026</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 my-5"></div>

                <div class="mb-5">
                    <h3 class="font-semibold text-gray-800 mb-4">
                        Isi Pengaduan
                    </h3>

                    <div class="space-y-4 text-sm">
                        <div>
                            <p class="text-gray-500 mb-1">Judul Pengaduan</p>
                            <p class="font-medium text-gray-800">
                                Lampu jalan mati
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 mb-1">Lokasi Kejadian</p>
                            <p class="font-medium text-gray-800">
                                Jalan RT 05 dekat pos ronda
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 mb-1">Keterangan</p>
                            <p class="text-gray-700 leading-relaxed">
                                Lampu jalan sudah beberapa hari tidak menyala,
                                sehingga kondisi jalan menjadi gelap pada malam hari.
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 mb-2">Foto Bukti</p>
                            <div
                                class="w-full sm:w-64 h-40 bg-gray-100 rounded-lg flex items-center justify-center text-sm text-gray-400">
                                Foto pengaduan
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 my-5"></div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status Pengaduan
                    </label>

                    <select name="status"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option selected>Baru</option>
                        <option>Selesai</option>
                    </select>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-6 pt-5 border-t border-gray-100">
                    <a href="{{ route('seksi-keamanan.pengaduan.index') }}"
                        class="px-4 py-2 text-sm text-center font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Kembali
                    </a>

                    <button type="button"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>