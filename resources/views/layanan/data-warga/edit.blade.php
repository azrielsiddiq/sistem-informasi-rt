<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <x-flash-message />

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">
                Edit Data Warga
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi data warga.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <form action="{{ route('layanan.data-warga.update', $warga) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap
                        </label>
                        <input type="text" name="nama"
                            value="{{ old('nama', $warga->nama) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            NIK
                        </label>
                        <input type="text" name="nik" maxlength="16"
                            value="{{ old('nik', $warga->nik) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Kartu Keluarga
                        </label>
                        <input type="text" name="no_kk" maxlength="16"
                            value="{{ old('no_kk', $warga->no_kk) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Kelamin
                        </label>
                        <select name="jenis_kelamin"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="L" @selected(old('jenis_kelamin', $warga->jenis_kelamin) === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $warga->jenis_kelamin) === 'P')>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tempat Lahir
                        </label>
                        <input type="text" name="tempat_lahir"
                            value="{{ old('tempat_lahir', $warga->tempat_lahir) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Lahir
                        </label>
                        <input type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $warga->tanggal_lahir?->format('Y-m-d')) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor HP
                        </label>
                        <input type="text" name="no_hp"
                            value="{{ old('no_hp', $warga->no_hp) }}"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Status dalam Keluarga
                        </label>
                        <select name="status_keluarga"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="Kepala Keluarga" @selected(old('status_keluarga', $warga->status_keluarga) === 'Kepala Keluarga')>Kepala Keluarga</option>
                            <option value="Istri" @selected(old('status_keluarga', $warga->status_keluarga) === 'Istri')>Istri</option>
                            <option value="Anak" @selected(old('status_keluarga', $warga->status_keluarga) === 'Anak')>Anak</option>
                            <option value="Anggota Keluarga" @selected(old('status_keluarga', $warga->status_keluarga) === 'Anggota Keluarga')>Anggota Keluarga</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat
                        </label>
                        <textarea name="alamat" rows="3"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('alamat', $warga->alamat) }}</textarea>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('layanan.data-warga.index') }}"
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
