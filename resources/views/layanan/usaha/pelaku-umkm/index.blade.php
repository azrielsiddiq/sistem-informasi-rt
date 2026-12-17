<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <x-flash-message />

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Jualan Saya
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi usaha dan produk yang kamu jual.
                </p>
            </div>

            @if ($umkm)
                <a href="{{ route('pelaku-umkm.usaha.edit') }}"
                    class="inline-flex justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                    Edit Jualan
                </a>
            @else
                <a href="{{ route('pelaku-umkm.usaha.tambah') }}"
                    class="inline-flex justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                    + Tambah Usaha
                </a>
            @endif
        </div>

        @if ($umkm)
            <div class="bg-white border border-gray-200 rounded-xl p-5 mb-5">
                <h3 class="font-semibold text-gray-800 mb-4">
                    Informasi Usaha
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">

                    <div>
                        <p class="text-gray-500">Nama Usaha</p>
                        <p class="font-medium text-gray-800 mt-1">{{ $umkm->nama_usaha }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nama Pemilik</p>
                        <p class="font-medium text-gray-800 mt-1">{{ $umkm->nama_pemilik }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kategori Usaha</p>
                        <p class="font-medium text-gray-800 mt-1">{{ $umkm->kategori }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nomor WhatsApp</p>
                        <p class="font-medium text-gray-800 mt-1">{{ $umkm->whatsapp }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Alamat Usaha</p>
                        <p class="font-medium text-gray-800 mt-1">{{ $umkm->alamat }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Jam Operasional</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ str_replace(':', '.', $umkm->jam_buka ?? '08.00') }} - {{ str_replace(':', '.', $umkm->jam_tutup ?? '21.00') }} WIB
                        </p>
                    </div>

                </div>

                <div class="mt-5 pt-4 border-t border-gray-100">
                    <p class="text-gray-500 text-sm">Lokasi Google Maps</p>
                    <a href="{{ $umkm->maps_url }}" target="_blank" class="text-sm text-blue-600 hover:underline mt-1 inline-block">
                        Lihat Lokasi Usaha
                    </a>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-semibold text-gray-800 mb-4">
                    Daftar Produk
                </h3>

                <div class="divide-y divide-gray-100">
                    @forelse ($umkm->produks as $produk)
                        <div class="flex items-center justify-between py-4">
                            <div>
                                <p class="font-medium text-gray-800">{{ $produk->nama_produk }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ $produk->kategori_produk ?? $umkm->kategori }}</p>
                            </div>
                            <p class="text-sm font-medium text-gray-800">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-gray-500">Belum ada produk terdaftar.</p>
                    @endforelse
                </div>
            </div>
        @else
            <div class="bg-white border border-gray-200 rounded-xl p-8 text-center">
                <p class="text-sm text-gray-500">Anda belum mendaftarkan data usaha UMKM.</p>
            </div>
        @endif

    </div>
</x-app-layout>
