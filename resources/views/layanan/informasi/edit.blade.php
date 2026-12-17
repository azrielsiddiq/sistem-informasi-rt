<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-4xl mx-auto px-4 py-6">

            <x-flash-message />

            <div class="mb-5">
                <h1 class="text-xl font-semibold text-gray-800">
                    Edit Informasi
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Perbarui informasi atau pengumuman RT.
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-8">

                <form action="{{ route('layanan.informasi.update', $informasi) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori Informasi
                        </label>

                        <select name="kategori" class="w-full rounded-xl border-gray-300 text-sm" required>
                            <option value="Informasi RT" @selected(old('kategori', $informasi->kategori) === 'Informasi RT')>Informasi RT</option>
                            <option value="Pengumuman" @selected(old('kategori', $informasi->kategori) === 'Pengumuman')>Pengumuman</option>
                            <option value="Kegiatan" @selected(old('kategori', $informasi->kategori) === 'Kegiatan')>Kegiatan</option>
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Informasi
                        </label>

                        <input type="text" name="judul" value="{{ old('judul', $informasi->judul) }}"
                            class="w-full rounded-xl border-gray-300 text-sm" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal
                            </label>

                            <input type="date" name="tanggal" value="{{ old('tanggal', $informasi->tanggal?->format('Y-m-d')) }}"
                                class="w-full rounded-xl border-gray-300 text-sm" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Waktu
                            </label>

                            <input type="time" name="waktu" value="{{ substr(str_replace('.', ':', (string) old('waktu', $informasi->waktu ?? '')), 0, 5) }}"
                                class="w-full rounded-xl border-gray-300 text-sm">
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Isi Informasi
                        </label>

                        <textarea name="isi" rows="5" class="w-full rounded-xl border-gray-300 text-sm" required>{{ old('isi', $informasi->isi) }}</textarea>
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

                                <input type="text" name="hari_tanggal_kegiatan"
                                    value="{{ old('hari_tanggal_kegiatan', $informasi->hari_tanggal_kegiatan) }}"
                                    class="w-full rounded-xl border-gray-300 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Waktu Kegiatan
                                </label>

                                <input type="text" name="waktu_kegiatan"
                                    value="{{ old('waktu_kegiatan', $informasi->waktu_kegiatan) }}"
                                    class="w-full rounded-xl border-gray-300 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tempat Kegiatan
                                </label>

                                <input type="text" name="tempat_kegiatan"
                                    value="{{ old('tempat_kegiatan', $informasi->tempat_kegiatan) }}"
                                    class="w-full rounded-xl border-gray-300 text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8">
                        <a href="{{ route('layanan.informasi.index') }}"
                            class="px-5 py-3 text-center text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                            class="px-5 py-3 text-sm font-semibold text-white bg-blue-600 rounded-xl hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
