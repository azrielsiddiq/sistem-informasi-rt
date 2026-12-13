<x-app-layout>
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    Tambah Jadwal Ronda
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Masukkan jadwal ronda warga yang akan dilaksanakan.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 sm:p-6">

                <form action="#" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Hari Ronda
                            </label>
                            <select name="hari"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih hari</option>
                                <option>Senin</option>
                                <option>Selasa</option>
                                <option>Rabu</option>
                                <option>Kamis</option>
                                <option>Jumat</option>
                                <option>Sabtu</option>
                                <option>Minggu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Waktu Ronda
                            </label>
                            <div class="flex items-center gap-2 px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg">
                                <span class="text-sm font-medium text-gray-700">
                                    22.00 - 04.00 WIB
                                </span>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Anggota
                            </label>
                            <textarea name="anggota" rows="3"
                                placeholder="Contoh: Andi, Budi, Rudi"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                            <p class="text-xs text-gray-400 mt-1">
                                Masukkan nama warga yang bertugas dalam regu tersebut.
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Keterangan
                            </label>
                            <textarea name="keterangan" rows="3"
                                placeholder="Keterangan tambahan (opsional)"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                        </div>

                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-6 pt-5 border-t border-gray-100">
                        <a href="#"
                            class="px-4 py-2 text-sm text-center font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                            Kembali
                        </a>

                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                            Simpan Jadwal
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>