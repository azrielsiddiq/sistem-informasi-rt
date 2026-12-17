<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-5xl mx-auto px-4 py-6 sm:px-6">

            <x-flash-message />

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Pengaduan Lingkungan
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Sampaikan keluhan dan permasalahan yang terjadi di lingkungan RT.
                </p>
            </div>

            <div class="bg-blue-600 rounded-2xl p-5 text-white shadow-sm mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-semibold text-lg">
                            Ada Masalah di Lingkungan?
                        </h2>
                        <p class="text-sm text-blue-100 mt-1">
                            Laporkan agar dapat segera ditindaklanjuti.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
                <h2 class="font-semibold text-gray-800 mb-1">
                    Formulir Pengaduan
                </h2>
                <p class="text-sm text-gray-500 mb-5">
                    Isi informasi berikut untuk menyampaikan pengaduan.
                </p>

                <form action="{{ route('layanan.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Judul Pengaduan
                            </label>
                            <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Lampu jalan mati"
                                class="w-full rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori Pengaduan
                            </label>
                            <select name="kategori"
                                class="w-full rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">Pilih kategori pengaduan</option>
                                @foreach (['Kebersihan Lingkungan', 'Keamanan', 'Fasilitas Umum', 'Infrastruktur Jalan', 'Ketertiban Warga', 'Lainnya'] as $kat)
                                    <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ $kat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Lokasi Kejadian
                            </label>
                            <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Masukkan lokasi kejadian"
                                class="w-full rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Deskripsi Pengaduan
                            </label>
                            <textarea name="deskripsi" rows="4" placeholder="Jelaskan permasalahan yang ingin dilaporkan..."
                                class="w-full rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Foto Pendukung
                            </label>
                            <input type="file" name="foto" accept="image/*"
                                class="w-full text-sm text-gray-500 border border-gray-200 rounded-xl p-3">
                            <p class="text-xs text-gray-400 mt-2">
                                Unggah foto jika diperlukan.
                            </p>
                        </div>

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-3 rounded-xl transition">
                            Kirim Pengaduan
                        </button>

                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
