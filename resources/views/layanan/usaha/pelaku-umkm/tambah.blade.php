<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                Tambah Data Usaha
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Masukkan informasi usaha agar dapat ditampilkan pada Direktori UMKM.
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
                        <input type="text" name="nama_usaha" placeholder="Masukkan nama usaha"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Pemilik
                        </label>
                        <input type="text" name="nama_pemilik" placeholder="Masukkan nama pemilik"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori Usaha
                        </label>
                        <select name="kategori"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih kategori</option>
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
                        <input type="text" name="whatsapp" placeholder="Contoh: 081234567890"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Usaha
                        </label>
                        <textarea name="alamat" rows="2" placeholder="Masukkan alamat lengkap usaha"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Link Google Maps
                        </label>
                        <input type="url" name="lokasi_maps" placeholder="Masukkan link Google Maps"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Buka
                        </label>
                        <input type="time" name="jam_buka"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Tutup
                        </label>
                        <input type="time" name="jam_tutup"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Foto Usaha / Produk
                        </label>
                        <input type="file" name="foto" accept="image/*"
                            class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg p-2">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Usaha
                        </label>
                        <textarea name="deskripsi" rows="3" placeholder="Ceritakan secara singkat tentang usaha Anda"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                </div>

                <div class="border-t border-gray-200 my-6"></div>

                <h3 class="font-semibold text-gray-800 mb-4">
                    Produk atau Menu
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Produk / Menu
                        </label>
                        <input type="text" name="nama_produk" placeholder="Contoh: Nasi Goreng"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Harga Produk
                        </label>
                        <input type="number" name="harga" placeholder="Contoh: 15000"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>

                <p class="text-xs text-gray-500 mt-3">
                    Tampilan ini masih statis. Nantinya produk dapat ditambahkan lebih dari satu.
                </p>

                <div class="flex justify-end gap-3 mt-6">
                    <a href="#"
                        class="px-4 py-2 text-sm border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        Kembali
                    </a>

                    <button type="submit"
                        class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan Usaha
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>