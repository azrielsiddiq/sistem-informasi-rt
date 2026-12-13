<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                Edit Data Usaha
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi usaha Anda.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">

            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf

                <h3 class="font-semibold text-gray-800 mb-4">
                    Informasi Usaha
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Usaha
                        </label>
                        <input type="text" value="Warung Makan Berkah"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Pemilik
                        </label>
                        <input type="text" value="Budi Santoso"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori Usaha
                        </label>
                        <select class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option>Makanan</option>
                            <option>Minuman</option>
                            <option>Jasa</option>
                            <option>Kerajinan</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor WhatsApp
                        </label>
                        <input type="text" value="081234567890"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Usaha
                        </label>
                        <textarea rows="2"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">Jl. Melati No. 10, RT 05</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Link Google Maps
                        </label>
                        <input type="url" value="https://maps.google.com/"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Buka
                        </label>
                        <input type="time" value="08:00"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Tutup
                        </label>
                        <input type="time" value="20:00"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Usaha
                        </label>
                        <textarea rows="3"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">Menyediakan berbagai makanan rumahan dengan harga terjangkau.</textarea>
                    </div>

                </div>

                <div class="border-t border-gray-200 my-6"></div>

                <h3 class="font-semibold text-gray-800 mb-4">
                    Produk atau Menu
                </h3>

                <div class="space-y-4">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Produk
                            </label>
                            <input type="text" value="Nasi Goreng"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Harga
                            </label>
                            <input type="number" value="15000"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Produk
                            </label>
                            <input type="text" value="Mie Goreng"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Harga
                            </label>
                            <input type="number" value="13000"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <a href="#"
                        class="px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        Kembali
                    </a>

                    <button type="submit"
                        class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>