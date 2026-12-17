<x-app-layout>
    <div class="p-4 sm:p-6 lg:p-8 max-w-4xl mx-auto">

        <x-flash-message />

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                Edit Kegiatan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Ubah informasi kegiatan warga.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <form action="{{ route('seksi-keamanan.kegiatan.update', $kegiatan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Kegiatan
                        </label>
                        <input type="text" name="nama_kegiatan"
                            value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Kegiatan
                            </label>
                            <input type="date" name="tanggal"
                                value="{{ old('tanggal', $kegiatan->tanggal?->format('Y-m-d')) }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Waktu Kegiatan
                            </label>
                            <input type="time" name="waktu"
                                value="{{ substr(str_replace('.', ':', (string) old('waktu', $kegiatan->waktu)), 0, 5) }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lokasi Kegiatan
                        </label>
                        <input type="text" name="lokasi"
                            value="{{ old('lokasi', $kegiatan->lokasi) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Kegiatan
                        </label>
                        <textarea name="deskripsi" rows="4"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Foto Kegiatan
                        </label>
                        <input type="file" name="foto" accept="image/*"
                            class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg p-2">
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('seksi-keamanan.kegiatan.index') }}"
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
