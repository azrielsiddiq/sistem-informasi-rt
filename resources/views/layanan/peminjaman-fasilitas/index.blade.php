<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            <x-flash-message />

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Peminjaman Fasilitas RT
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi fasilitas dan pengajuan peminjaman.
                </p>
            </div>

            <div class="mb-8 rounded-xl border border-gray-200 bg-white p-5">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Daftar Fasilitas RT
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Fasilitas yang dapat dipinjam oleh warga.
                    </p>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse ($fasilitasList as $fasilitas)
                        <div class="flex items-center justify-between gap-3 py-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-800">
                                    {{ $fasilitas->nama }}
                                </h3>
                                <p class="mt-1 text-xs text-gray-500">
                                    Jumlah: {{ $fasilitas->jumlah_total }} unit · Tersedia: {{ $fasilitas->jumlah_tersedia }} unit
                                </p>
                            </div>
                            @if ($fasilitas->jumlah_tersedia > 0)
                                <span class="shrink-0 rounded-full bg-green-50 px-3 py-1 text-xs text-green-600">
                                    Tersedia
                                </span>
                            @else
                                <span class="shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs text-red-600">
                                    Tidak Tersedia
                                </span>
                            @endif
                        </div>
                    @empty
                        <p class="py-4 text-sm text-gray-500">Belum ada fasilitas RT terdaftar.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
                <div class="mb-6 border-b border-gray-100 pb-4">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Form Peminjaman
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Silakan lengkapi data berikut untuk mengajukan peminjaman.
                    </p>
                </div>

                <form action="{{ route('layanan.peminjaman-fasilitas.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Nama Peminjam
                            </label>
                            <input type="text" name="nama_peminjam" value="{{ old('nama_peminjam', Auth::user()->name) }}"
                                placeholder="Masukkan nama lengkap"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Nomor WhatsApp
                            </label>
                            <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                                placeholder="Masukkan nomor WhatsApp"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Pilih Fasilitas
                            </label>
                            <select name="fasilitas_id"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">Pilih fasilitas</option>
                                @foreach ($fasilitasList as $fasilitas)
                                    <option value="{{ $fasilitas->id }}"
                                        @disabled($fasilitas->jumlah_tersedia <= 0)
                                        @selected((string) old('fasilitas_id') === (string) $fasilitas->id)>
                                        {{ $fasilitas->nama }}{{ $fasilitas->jumlah_tersedia <= 0 ? ' (Tidak Tersedia)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Jumlah Peminjaman
                            </label>
                            <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" placeholder="Masukkan jumlah"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Tanggal Peminjaman
                            </label>
                            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Tanggal Pengembalian
                            </label>
                            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Keperluan Peminjaman
                            </label>
                            <textarea name="keperluan" rows="4" placeholder="Tuliskan keperluan peminjaman fasilitas..."
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('keperluan') }}</textarea>
                        </div>

                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                            Ajukan Peminjaman
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
