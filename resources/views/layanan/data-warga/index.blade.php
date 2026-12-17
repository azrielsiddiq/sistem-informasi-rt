<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <x-flash-message />

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Data Warga
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Mengelola data penduduk di lingkungan RT.
                </p>
            </div>

            <a href="{{ route('layanan.data-warga.tambah') }}"
                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                + Tambah Warga
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Total Warga</p>
                <h3 class="text-2xl font-semibold text-gray-800 mt-1">{{ $totalWarga }}</h3>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Laki-laki</p>
                <h3 class="text-2xl font-semibold text-blue-600 mt-1">{{ $totalLakiLaki }}</h3>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Perempuan</p>
                <h3 class="text-2xl font-semibold text-pink-600 mt-1">{{ $totalPerempuan }}</h3>
            </div>

        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-4">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <h3 class="font-semibold text-gray-800">
                    Daftar Data Warga
                </h3>

                <form method="GET" action="{{ route('layanan.data-warga.index') }}" class="w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search ?? '' }}"
                        placeholder="Cari nama atau NIK..."
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">

                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">No.</th>
                            <th class="px-4 py-3 font-medium">Nama Lengkap</th>
                            <th class="px-4 py-3 font-medium">NIK</th>
                            <th class="px-4 py-3 font-medium">Nomor KK</th>
                            <th class="px-4 py-3 font-medium">Jenis Kelamin</th>
                            <th class="px-4 py-3 font-medium">Tempat Lahir</th>
                            <th class="px-4 py-3 font-medium">Tanggal Lahir</th>
                            <th class="px-4 py-3 font-medium">Nomor HP</th>
                            <th class="px-4 py-3 font-medium">Status Keluarga</th>
                            <th class="px-4 py-3 font-medium">Alamat</th>
                            <th class="px-4 py-3 font-medium text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($wargas as $index => $warga)
                            <tr>
                                <td class="px-4 py-3">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-medium">{{ $warga->nama }}</td>
                                <td class="px-4 py-3">{{ $warga->nik }}</td>
                                <td class="px-4 py-3">{{ $warga->no_kk }}</td>
                                <td class="px-4 py-3">{{ $warga->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td class="px-4 py-3">{{ $warga->tempat_lahir }}</td>
                                <td class="px-4 py-3">{{ $warga->tanggal_lahir?->translatedFormat('d F Y') }}</td>
                                <td class="px-4 py-3">{{ $warga->no_hp ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $warga->status_keluarga }}</td>
                                <td class="px-4 py-3">{{ $warga->alamat }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('layanan.data-warga.edit', $warga) }}"
                                            class="text-blue-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('layanan.data-warga.destroy', $warga) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus data warga ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data warga.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-gray-500 mt-4">
                Menampilkan {{ $wargas->count() }} dari {{ $totalWarga }} data warga.
            </p>

        </div>
    </div>
</x-app-layout>
