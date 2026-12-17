<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-5xl mx-auto px-4 py-6 sm:px-6">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Direktori UMKM
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kenali dan temukan berbagai usaha milik warga RT.
                </p>
            </div>

            <form method="GET" action="{{ route('layanan.direktori-umkm.index') }}" class="mb-5">
                <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama usaha atau produk..."
                    class="w-full rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
            </form>

            <div class="space-y-5">
                @forelse ($umkms as $umkm)
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">

                        <div class="p-5">
                            <span class="text-xs bg-orange-50 text-orange-600 px-3 py-1 rounded-full">
                                {{ $umkm->kategori }}
                            </span>

                            <h2 class="font-bold text-lg text-gray-800 mt-3">
                                {{ $umkm->nama_usaha }}
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                Pemilik: {{ $umkm->nama_pemilik }}
                            </p>

                            @if ($umkm->produks->isNotEmpty())
                                <div class="border-t border-gray-100 mt-4 pt-4">
                                    <h3 class="text-sm font-semibold text-gray-800 mb-3">
                                        Daftar Menu
                                    </h3>

                                    <div class="space-y-2 text-sm">
                                        @foreach ($umkm->produks as $produk)
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">{{ $produk->nama_produk }}</span>
                                                <span class="font-medium text-gray-800">Rp{{ number_format($produk->harga, 0, ',', '.') }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="border-t border-gray-100 mt-4 pt-4 space-y-3 text-sm">

                                <div class="flex gap-3">
                                    <span>📍</span>
                                    <p class="text-gray-600">
                                        {{ $umkm->alamat }}
                                    </p>
                                </div>

                                @if ($umkm->jam_buka || $umkm->jam_tutup)
                                    <div class="flex gap-3">
                                        <span>🕒</span>
                                        <p class="text-gray-600">
                                            {{ str_replace(':', '.', $umkm->jam_buka ?? '08.00') }} – {{ str_replace(':', '.', $umkm->jam_tutup ?? '21.00') }} WIB
                                        </p>
                                    </div>
                                @endif

                                <div class="flex gap-3">
                                    <span>📞</span>
                                    <p class="text-gray-600">
                                        {{ $umkm->whatsapp }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mt-5">
                                <a href="{{ $umkm->maps_url }}"
                                    target="_blank"
                                    class="text-center bg-blue-50 text-blue-600 hover:bg-blue-100 py-3 rounded-xl text-sm font-semibold">
                                    Lihat Maps
                                </a>

                                <a href="{{ $umkm->whatsapp_url }}" target="_blank"
                                    class="text-center bg-green-50 text-green-600 hover:bg-green-100 py-3 rounded-xl text-sm font-semibold">
                                    WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center">
                        <p class="text-sm text-gray-500">Belum ada data usaha UMKM terdaftar.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
