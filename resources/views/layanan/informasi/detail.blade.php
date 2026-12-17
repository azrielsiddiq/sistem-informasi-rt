<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-4xl mx-auto px-4 py-6">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-5 md:p-8 border-b border-gray-100">
                    <span
                        class="inline-flex px-3 py-1 text-xs font-medium
                        text-blue-700 bg-blue-50 rounded-full">
                        {{ $informasi->kategori }}
                    </span>

                    <h1 class="mt-4 text-2xl md:text-3xl font-bold text-gray-800">
                        {{ $informasi->judul }}
                    </h1>

                    <div class="flex flex-wrap gap-4 mt-4 text-sm text-gray-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $informasi->tanggal?->translatedFormat('d F Y') }}
                        </span>

                        @if ($informasi->waktu)
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" stroke-width="2" />
                                    <path stroke-linecap="round" stroke-width="2" d="M12 7v5l3 2" />
                                </svg>
                                {{ $informasi->waktu }} WIB
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-5 md:p-8">

                    <div class="text-gray-700 text-sm md:text-base leading-7 space-y-4">
                        <p class="whitespace-pre-line">{{ $informasi->isi }}</p>

                        @if ($informasi->hari_tanggal_kegiatan || $informasi->waktu_kegiatan || $informasi->tempat_kegiatan)
                            <p class="font-semibold text-gray-800">
                                Kegiatan akan dilaksanakan pada:
                            </p>

                            <div class="bg-blue-50 rounded-xl p-4 space-y-3">
                                @if ($informasi->hari_tanggal_kegiatan)
                                    <div class="flex justify-between gap-3">
                                        <span class="text-gray-500">Hari / Tanggal</span>
                                        <span class="font-medium text-gray-800 text-right">{{ $informasi->hari_tanggal_kegiatan }}</span>
                                    </div>
                                @endif

                                @if ($informasi->waktu_kegiatan)
                                    <div class="flex justify-between gap-3">
                                        <span class="text-gray-500">Waktu</span>
                                        <span class="font-medium text-gray-800">{{ $informasi->waktu_kegiatan }}</span>
                                    </div>
                                @endif

                                @if ($informasi->tempat_kegiatan)
                                    <div class="flex justify-between gap-3">
                                        <span class="text-gray-500">Tempat</span>
                                        <span class="font-medium text-gray-800">{{ $informasi->tempat_kegiatan }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div class="px-5 md:px-8 py-5 bg-gray-50 border-t border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 11c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-7 9a7 7 0 0114 0" />
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $informasi->user?->name ?? 'Pengurus RT' }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Informasi resmi lingkungan RT
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-6">
                <a href="{{ route('layanan.informasi.index') }}"
                    class="w-full flex items-center justify-center gap-2
                    px-5 py-3.5 bg-white border border-gray-200
                    text-gray-700 font-semibold text-sm rounded-xl
                    shadow-sm hover:bg-gray-50 active:scale-[0.98]
                    transition duration-200">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>

                    Kembali
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
