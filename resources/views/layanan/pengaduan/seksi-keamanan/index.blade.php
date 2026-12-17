<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <x-flash-message />

            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    Pengaduan Warga
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Lihat dan tindak lanjuti pengaduan dari warga.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Total Pengaduan</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">{{ $totalPengaduan }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Seluruh pengaduan warga</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Pengaduan Baru</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">{{ $pengaduanBaru }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Belum ditangani</p>
                </div>

            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100">

                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">
                        Daftar Pengaduan
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Pengaduan yang dikirim oleh warga.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 font-medium">No</th>
                                <th class="px-5 py-3 font-medium">Nama Pelapor</th>
                                <th class="px-5 py-3 font-medium">Pengaduan</th>
                                <th class="px-5 py-3 font-medium">Tanggal</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                                <th class="px-5 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse ($pengaduans as $index => $pengaduan)
                                <tr>
                                    <td class="px-5 py-4">{{ $index + 1 }}</td>
                                    <td class="px-5 py-4">{{ $pengaduan->user?->name ?? 'Warga' }}</td>
                                    <td class="px-5 py-4">{{ $pengaduan->judul }}</td>
                                    <td class="px-5 py-4">{{ $pengaduan->created_at?->translatedFormat('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        @if ($pengaduan->status === 'Selesai')
                                            <span
                                                class="px-2.5 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                                Selesai
                                            </span>
                                        @elseif ($pengaduan->status === 'Diproses')
                                            <span
                                                class="px-2.5 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                                Diproses
                                            </span>
                                        @else
                                            <span
                                                class="px-2.5 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                                                {{ $pengaduan->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <a href="{{ route('seksi-keamanan.pengaduan.detail', $pengaduan) }}"
                                            class="text-blue-600 hover:text-blue-800 font-medium">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-6 text-center text-gray-500">
                                        Belum ada pengaduan warga.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Pengaduan ditangani oleh Seksi Keamanan sesuai laporan warga.
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
