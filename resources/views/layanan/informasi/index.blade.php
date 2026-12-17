<x-dashboard-layout title="Informasi" description="Informasi dan pengumuman terbaru untuk seluruh warga RT.">

    <x-flash-message />

    <div class="space-y-6">
        <div class="bg-white border border-gray-200 rounded-xl p-4">
            <form method="GET" action="{{ route('layanan.informasi.index') }}" class="relative">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m21 21-4.5-4.5m2-5.5a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
                </svg>

                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari informasi atau pengumuman..."
                    class="w-full pl-10 pr-4 py-3 text-sm border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500">
            </form>
        </div>

        @if (in_array(Auth::user()->role, ['ketua_rt', 'sekretaris', 'seksi_kegiatan_humas']))
            <a href="{{ route('layanan.informasi.tambah') }}"
                class="inline-flex justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                + Tambah Informasi
            </a>
        @endif

        <div class="space-y-4">
            @forelse ($informasis as $info)
                <div class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-sm transition">

                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-3 py-1 text-xs font-medium text-blue-700 bg-blue-50 rounded-full">
                            {{ $info->kategori }}
                        </span>
                        <span class="text-xs text-gray-400">
                            {{ $info->tanggal?->translatedFormat('d F Y') }}
                        </span>
                    </div>

                    <h3 class="text-base font-semibold text-gray-800">
                        {{ $info->judul }}
                    </h3>

                    <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                        {{ $info->isi }}
                    </p>

                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs text-gray-500">
                            Oleh: {{ $info->user?->name ?? 'Pengurus RT' }}
                        </span>
                        <div class="flex items-center gap-4">
                            @if (in_array(Auth::user()->role, ['ketua_rt', 'sekretaris', 'seksi_kegiatan_humas']))
                                <a href="{{ route('layanan.informasi.edit', $info) }}"
                                    class="text-sm font-medium text-gray-600 hover:text-blue-600">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('layanan.informasi.destroy', $info) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus informasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-sm font-medium text-red-600 hover:text-red-700">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('layanan.informasi.detail', $info) }}"
                                class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                Lihat detail
                            </a>
                        </div>
                    </div>

                </div>
            @empty
                <div class="bg-white border border-gray-200 rounded-xl p-8 text-center">
                    <p class="text-sm text-gray-500">Belum ada informasi atau pengumuman.</p>
                </div>
            @endforelse
        </div>

    </div>

</x-dashboard-layout>
