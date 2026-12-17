<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Kegiatan Warga</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar kegiatan di lingkungan RT.
                </p>
            </div>

            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    Daftar Kegiatan
                </h2>
            </div>

            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-4">
                <h2 class="mb-3 text-sm font-semibold text-gray-700">
                    Filter Kegiatan
                </h2>

                <form method="GET" action="{{ route('layanan.kegiatan.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm text-gray-600">Bulan</label>
                        <select name="bulan" onchange="this.form.submit()"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Bulan</option>
                            @foreach (array_keys(\App\Models\Iuran::BULAN_MAP) as $namaBulan)
                                <option value="{{ $namaBulan }}" @selected(($bulan ?? '') === $namaBulan)>{{ $namaBulan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm text-gray-600">Tahun</label>
                        <select name="tahun" onchange="this.form.submit()"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Tahun</option>
                            @foreach ($tahunOptions as $thn)
                                <option value="{{ $thn }}" @selected((string) ($tahun ?? '') === (string) $thn)>{{ $thn }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>


            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($kegiatans as $kegiatan)
                    <div class="overflow-hidden rounded-xl border bg-white">
                        <img src="{{ $kegiatan->foto ? asset('storage/' . $kegiatan->foto) : 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=700' }}"
                            alt="{{ $kegiatan->nama_kegiatan }}"
                            class="h-44 w-full object-cover">

                        <div class="p-5">
                            <div class="mb-3">
                                @if ($kegiatan->is_mendatang)
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs text-blue-600">
                                        Akan Datang
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">
                                        Selesai
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-semibold text-gray-800">
                                {{ $kegiatan->nama_kegiatan }}
                            </h3>

                            <p class="mt-2 text-sm text-gray-500">
                                {{ $kegiatan->deskripsi }}
                            </p>

                            <div class="mt-4 border-t pt-3 text-sm text-gray-500">
                                <p>{{ $kegiatan->tanggal?->translatedFormat('l, d F Y') }}</p>
                                <p class="mt-1">{{ $kegiatan->waktu }} WIB</p>
                                <p class="mt-1">{{ $kegiatan->lokasi }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-xl border border-gray-200 bg-white p-8 text-center">
                        <p class="text-sm text-gray-500">Belum ada kegiatan warga.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
