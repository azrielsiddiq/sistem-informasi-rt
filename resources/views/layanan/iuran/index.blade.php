<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="max-w-5xl mx-auto px-4 py-6 sm:px-6">

            <x-flash-message />

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Iuran Warga
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi dan transparansi dana iuran lingkungan RT.
                </p>
                <br>
                @if (Auth::user()->role === 'bendahara')
                    <a href="{{ route('layanan.iuran.tambah') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5
            bg-blue-600 text-white text-sm font-medium rounded-xl
            hover:bg-blue-700 transition">
                        <span>+</span>
                        Tambah Iuran
                    </a>
                @endif
            </div>

            <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-sm mb-5">
                <p class="text-sm text-blue-100">
                    Total Dana Terkumpul
                </p>

                <h2 class="text-3xl font-bold mt-2">
                    Rp{{ number_format($totalDanaTerkumpul, 0, ',', '.') }}
                </h2>

                <p class="text-sm text-blue-100 mt-3">
                    Periode {{ $periodeTerbaru }}
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <p class="text-xs text-gray-500">
                        Iuran Per Bulan
                    </p>
                    <h3 class="text-xl font-bold text-gray-800 mt-2">
                        Rp{{ number_format($iuranPerBulan, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">
                        Per kepala keluarga
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <p class="text-xs text-gray-500">
                        Jumlah Kepala Keluarga
                    </p>
                    <h3 class="text-xl font-bold text-gray-800 mt-2">
                        {{ $jumlahKk }} KK
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">
                        Warga terdaftar
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-5">

                <div class="p-5 border-b border-gray-100">
                    <h2 class="font-semibold text-gray-800">
                        Riwayat Dana Iuran
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Total dana yang terkumpul setiap bulan.
                    </p>
                </div>

                <form method="GET" action="{{ route('layanan.iuran.index') }}" class="p-5 flex flex-col sm:flex-row gap-3">
                    <select name="bulan" onchange="this.form.submit()"
                        class="w-full sm:w-1/2 rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Bulan</option>
                        @foreach (array_keys(\App\Models\Iuran::BULAN_MAP) as $namaBulan)
                            <option value="{{ $namaBulan }}" @selected(($bulan ?? '') === $namaBulan)>{{ $namaBulan }}</option>
                        @endforeach
                    </select>

                    <select name="tahun" onchange="this.form.submit()"
                        class="w-full sm:w-1/2 rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Tahun</option>
                        @foreach ($tahunOptions as $thn)
                            <option value="{{ $thn }}" @selected((string) ($tahun ?? '') === (string) $thn)>{{ $thn }}</option>
                        @endforeach
                    </select>
                </form>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-medium">No.</th>
                                <th class="px-5 py-3 font-medium">Bulan</th>
                                <th class="px-5 py-3 font-medium">Tahun</th>
                                <th class="px-5 py-3 font-medium">Dana Terkumpul</th>

                                @if (Auth::user()->role === 'bendahara')
                                    <th class="px-5 py-3 font-medium text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse ($iurans as $index => $iuran)
                                <tr>
                                    <td class="px-5 py-4">{{ $index + 1 }}</td>
                                    <td class="px-5 py-4 font-medium">{{ $iuran->bulan }}</td>
                                    <td class="px-5 py-4">{{ $iuran->tahun }}</td>
                                    <td class="px-5 py-4 font-semibold text-blue-600">Rp{{ number_format($iuran->total_dana, 0, ',', '.') }}</td>

                                    @if (Auth::user()->role === 'bendahara')
                                        <td class="px-5 py-4 text-right">
                                            <a href="{{ route('layanan.iuran.edit', $iuran) }}"
                                                class="inline-flex px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                                Edit
                                            </a>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->role === 'bendahara' ? 5 : 4 }}" class="px-5 py-6 text-center text-gray-500">
                                        Belum ada data iuran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="sm:hidden divide-y divide-gray-100">
                    @forelse ($iurans as $iuran)
                        <div class="p-4 flex justify-between items-center gap-3">
                            <div>
                                <p class="font-medium text-gray-800">{{ $iuran->bulan }} {{ $iuran->tahun }}</p>
                                <p class="text-xs text-gray-400 mt-1">Dana terkumpul</p>
                                <p class="font-semibold text-blue-600 mt-1">Rp{{ number_format($iuran->total_dana, 0, ',', '.') }}</p>
                            </div>

                            @if (Auth::user()->role === 'bendahara')
                                <a href="{{ route('layanan.iuran.edit', $iuran) }}"
                                    class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg">
                                    Edit
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-gray-500">
                            Belum ada data iuran.
                        </div>
                    @endforelse
                </div>

            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h2 class="font-semibold text-gray-800 mb-4">
                    Informasi Pembayaran
                </h2>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            Jadwal Pembayaran
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Tanggal 1–10 setiap bulan.
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            Metode Pembayaran
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Pembayaran tunai kepada bendahara RT.
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-800">
                            Penggunaan Dana
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Untuk kebutuhan kebersihan, keamanan,
                            dan kegiatan lingkungan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
