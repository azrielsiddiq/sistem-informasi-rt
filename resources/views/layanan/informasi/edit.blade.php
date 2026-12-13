<x-app-layout>
    <div class="max-w-3xl mx-auto">

        <div class="mb-5">
            <h2 class="text-xl font-semibold text-gray-800">
                Edit Informasi
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi atau pengumuman RT.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <form>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Judul Informasi
                    </label>
                    <input type="text" value="Kerja Bakti Lingkungan RT"
                        class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kategori
                    </label>
                    <select class="w-full rounded-lg border-gray-300 text-sm">
                        <option>Informasi</option>
                        <option selected>Pengumuman</option>
                    </select>
                </div>
                <x-app-layout>
                    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
                        <div class="max-w-4xl mx-auto px-4 py-6">

                            <div class="mb-5">
                                <h1 class="text-xl font-semibold text-gray-800">
                                    Edit Informasi
                                </h1>
                                <p class="text-sm text-gray-500 mt-1">
                                    Perbarui informasi atau pengumuman RT.
                                </p>
                            </div>

                            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-8">

                                <form>

                                    <div class="mb-5">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Kategori Informasi
                                        </label>

                                        <select class="w-full rounded-xl border-gray-300 text-sm">
                                            <option>Informasi RT</option>
                                            <option>Pengumuman</option>
                                            <option>Kegiatan</option>
                                        </select>
                                    </div>

                                    <div class="mb-5">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Judul Informasi
                                        </label>

                                        <input type="text" value="Pemberitahuan Kerja Bakti Lingkungan"
                                            class="w-full rounded-xl border-gray-300 text-sm">
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Tanggal
                                            </label>

                                            <input type="date" value="2026-12-12"
                                                class="w-full rounded-xl border-gray-300 text-sm">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Waktu
                                            </label>

                                            <input type="time" value="08:00"
                                                class="w-full rounded-xl border-gray-300 text-sm">
                                        </div>
                                    </div>


                                    <div class="mb-5">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Isi Informasi
                                        </label>

                                        <textarea rows="5" class="w-full rounded-xl border-gray-300 text-sm">Kepada seluruh warga RT, diberitahukan bahwa kegiatan kerja bakti lingkungan akan dilaksanakan sebagai bentuk kepedulian bersama terhadap kebersihan dan kenyamanan lingkungan.</textarea>
                                    </div>

                                    <div class="border-t border-gray-100 pt-5 mt-6">
                                        <h3 class="font-semibold text-gray-800 mb-4">
                                            Detail Kegiatan
                                        </h3>

                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Hari / Tanggal Kegiatan
                                                </label>

                                                <input type="text" value="Minggu, 14 Desember 2026"
                                                    class="w-full rounded-xl border-gray-300 text-sm">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Waktu Kegiatan
                                                </label>

                                                <input type="text" value="07.00 WIB - Selesai"
                                                    class="w-full rounded-xl border-gray-300 text-sm">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Tempat Kegiatan
                                                </label>

                                                <input type="text" value="Lingkungan RT"
                                                    class="w-full rounded-xl border-gray-300 text-sm">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8">
                                        <a href="#"
                                            class="px-5 py-3 text-center text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50">
                                            Batal
                                        </a>

                                        <button type="button"
                                            class="px-5 py-3 text-sm font-semibold text-white bg-blue-600 rounded-xl hover:bg-blue-700">
                                            Simpan Perubahan
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </x-app-layout>


                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Isi Informasi
                    </label>
                    <textarea rows="5" class="w-full rounded-lg border-gray-300 text-sm">Diberitahukan kepada seluruh warga untuk mengikuti kegiatan kerja bakti pada hari Minggu pukul 07.00 WIB.</textarea>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="#" class="px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-600">
                        Batal
                    </a>

                    <button type="button" class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>