<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <x-flash-message />

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                Edit Data Usaha
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi usaha Anda.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">

            <form action="{{ route('pelaku-umkm.usaha.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h3 class="font-semibold text-gray-800 mb-4">
                    Informasi Usaha
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Usaha
                        </label>
                        <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $umkm->nama_usaha) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Pemilik
                        </label>
                        <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $umkm->nama_pemilik) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori Usaha
                        </label>
                        <select name="kategori" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @foreach (['Makanan', 'Minuman', 'Jasa', 'Kerajinan', 'Lainnya'] as $kat)
                                <option value="{{ $kat }}" @selected(old('kategori', $umkm->kategori) === $kat)>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor WhatsApp
                        </label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $umkm->whatsapp) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Usaha
                        </label>
                        <textarea name="alamat" rows="2"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('alamat', $umkm->alamat) }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Link Google Maps
                        </label>
                        <input type="url" name="lokasi_maps" value="{{ old('lokasi_maps', $umkm->lokasi_maps) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Buka
                        </label>
                        <input type="time" name="jam_buka" value="{{ old('jam_buka', $umkm->jam_buka) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jam Tutup
                        </label>
                        <input type="time" name="jam_tutup" value="{{ old('jam_tutup', $umkm->jam_tutup) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Usaha
                        </label>
                        <textarea name="deskripsi" rows="3"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                    </div>

                </div>

                <div class="border-t border-gray-200 my-6"></div>

                <h3 class="font-semibold text-gray-800 mb-4">
                    Produk atau Menu
                </h3>

                <div class="space-y-4">
                    @foreach ($umkm->produks as $index => $produk)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nama Produk
                                </label>
                                <input type="text" name="produks[{{ $index }}][nama_produk]" value="{{ $produk->nama_produk }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Harga
                                </label>
                                <input type="number" name="produks[{{ $index }}][harga]" value="{{ $produk->harga }}"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>
                    @endforeach

                    @php $nextIndex = $umkm->produks->count(); @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Produk (Baru)
                            </label>
                            <input type="text" name="produks[{{ $nextIndex }}][nama_produk]" placeholder="Tambah produk baru (opsional)"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Harga
                            </label>
                            <input type="number" name="produks[{{ $nextIndex }}][harga]" placeholder="Contoh: 15000"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('pelaku-umkm.usaha.index') }}"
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
