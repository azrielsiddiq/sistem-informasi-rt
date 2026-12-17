<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-3xl mx-auto px-4 py-6">

            <x-flash-message />

            <div class="mb-5">
                <h1 class="text-xl font-semibold text-gray-800">
                    Edit Data Iuran
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Perbarui data dana iuran warga.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 md:p-8">

                <form action="{{ route('layanan.iuran.update', $iuran) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Bulan
                        </label>

                        <select name="bulan" class="w-full rounded-xl border-gray-300 text-sm" required>
                            @foreach (array_keys(\App\Models\Iuran::BULAN_MAP) as $namaBulan)
                                <option value="{{ $namaBulan }}" @selected(old('bulan', $iuran->bulan) === $namaBulan)>{{ $namaBulan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tahun
                        </label>

                        <input type="number" name="tahun" value="{{ old('tahun', $iuran->tahun) }}" class="w-full rounded-xl border-gray-300 text-sm" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Total Dana Terkumpul
                        </label>

                        <input type="number" name="total_dana" value="{{ old('total_dana', $iuran->total_dana) }}" class="w-full rounded-xl border-gray-300 text-sm" required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Keterangan
                        </label>

                        <textarea name="keterangan" rows="3" class="w-full rounded-xl border-gray-300 text-sm">{{ old('keterangan', $iuran->keterangan) }}</textarea>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8">
                        <a href="{{ route('layanan.iuran.index') }}"
                            class="px-5 py-3 text-center text-sm font-medium
                            text-gray-700 bg-white border border-gray-200
                            rounded-xl hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                            class="px-5 py-3 text-sm font-semibold text-white
                            bg-blue-600 rounded-xl hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
