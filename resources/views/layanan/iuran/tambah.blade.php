<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-3xl mx-auto px-4 py-6">

            <div class="mb-5">
                <h1 class="text-xl font-semibold text-gray-800">
                    Tambah Data Iuran
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Tambahkan laporan dana iuran warga setiap bulan.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 md:p-8">

                <form>
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Bulan
                        </label>

                        <select class="w-full rounded-xl border-gray-300 text-sm">
                            <option value="">Pilih bulan</option>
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

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tahun
                        </label>

                        <input type="number" placeholder="Contoh: 2026"
                            class="w-full rounded-xl border-gray-300 text-sm">
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Total Dana Terkumpul
                        </label>

                        <input type="number" placeholder="Contoh: 1000000"
                            class="w-full rounded-xl border-gray-300 text-sm">
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Keterangan
                        </label>

                        <textarea rows="3" placeholder="Tambahkan keterangan jika diperlukan..."
                            class="w-full rounded-xl border-gray-300 text-sm"></textarea>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8">
                        <a href="#"
                            class="px-5 py-3 text-center text-sm font-medium
                            text-gray-700 bg-white border border-gray-200
                            rounded-xl hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="button"
                            class="px-5 py-3 text-sm font-semibold text-white
                            bg-blue-600 rounded-xl hover:bg-blue-700">
                            Simpan Data Iuran
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>