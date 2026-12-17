<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <x-flash-message />

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Kelola Kegiatan Warga
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Daftar kegiatan yang akan diinformasikan kepada warga.
                </p>
            </div>

            <a href="{{ route('seksi-keamanan.kegiatan.tambah') }}"
                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                + Tambah Kegiatan
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Total Kegiatan</p>
                <h3 class="text-2xl font-semibold text-gray-800 mt-1">{{ $totalKegiatan }}</h3>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-4">
                <p class="text-sm text-gray-500">Kegiatan Mendatang</p>
                <h3 class="text-2xl font-semibold text-blue-600 mt-1">{{ $kegiatanMendatang }}</h3>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <h3 class="font-semibold text-gray-800 mb-4">
                Daftar Kegiatan
            </h3>

            <div class="space-y-4">
                @forelse ($kegiatans as $kegiatan)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div>
                                <h4 class="font-medium text-gray-800">
                                    {{ $kegiatan->nama_kegiatan }}
                                </h4>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $kegiatan->tanggal?->translatedFormat('l, d F Y') }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    Pukul {{ $kegiatan->waktu }} WIB
                                </p>
                                <p class="text-sm text-gray-500">
                                    Lokasi: {{ $kegiatan->lokasi }}
                                </p>
                            </div>

                            @if ($kegiatan->is_mendatang)
                                <span class="w-fit text-xs px-3 py-1 rounded-full bg-blue-100 text-blue-700">
                                    Mendatang
                                </span>
                            @else
                                <span class="w-fit text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-600">
                                    Selesai
                                </span>
                            @endif
                        </div>

                        <div class="flex gap-4 mt-4 pt-3 border-t border-gray-100">
                            <a href="{{ route('seksi-keamanan.kegiatan.edit', $kegiatan) }}"
                                class="text-sm text-blue-600 hover:underline">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('seksi-keamanan.kegiatan.destroy', $kegiatan) }}"
                                onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="border border-gray-200 rounded-lg p-6 text-center text-sm text-gray-500">
                        Belum ada kegiatan warga.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
