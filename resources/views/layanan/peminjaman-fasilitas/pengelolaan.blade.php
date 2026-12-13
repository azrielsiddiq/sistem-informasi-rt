<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Peminjaman Fasilitas RT
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar pengajuan peminjaman fasilitas oleh warga.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5">

                <div class="mb-5">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Daftar Pengajuan
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Informasi dan status peminjaman fasilitas RT.
                    </p>
                </div>

                <div class="space-y-4">

                    <div class="rounded-lg border border-gray-200 p-4">

                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Budi Santoso
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    Kursi Plastik · 20 Unit
                                </p>

                                <div class="mt-3 space-y-1 text-sm text-gray-600">
                                    <p>
                                        Tanggal Pinjam: 15 Desember 2026
                                    </p>
                                    <p>
                                        Tanggal Kembali: 16 Desember 2026
                                    </p>
                                    <p>
                                        Keperluan: Acara syukuran keluarga.
                                    </p>
                                </div>
                            </div>

                            @if (Auth::user()->role === 'seksi_kegiatan_humas')
                                <select
                                    class="w-36 shrink-0 rounded-lg border-gray-300 text-xs focus:border-blue-500 focus:ring-blue-500 sm:w-44">
                                    <option value="menunggu" selected>Menunggu Persetujuan</option>
                                    <option value="disetujui">Disetujui</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                            @else
                                <span
                                    class="shrink-0 rounded-full bg-yellow-50 px-3 py-1 text-xs font-medium text-yellow-700">
                                    Menunggu
                                </span>
                            @endif

                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">

                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Andi Pratama
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    Meja Lipat · 5 Unit
                                </p>

                                <div class="mt-3 space-y-1 text-sm text-gray-600">
                                    <p>
                                        Tanggal Pinjam: 18 Desember 2026
                                    </p>
                                    <p>
                                        Tanggal Kembali: 19 Desember 2026
                                    </p>
                                    <p>
                                        Keperluan: Kegiatan pertemuan warga.
                                    </p>
                                </div>
                            </div>

                            @if (Auth::user()->role === 'seksi_kegiatan_humas')
                                <select
                                    class="w-36 shrink-0 rounded-lg border-gray-300 text-xs focus:border-blue-500 focus:ring-blue-500 sm:w-44">
                                    <option value="menunggu">Menunggu Persetujuan</option>
                                    <option value="disetujui" selected>Disetujui</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                            @else
                                <span
                                    class="shrink-0 rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                    Disetujui
                                </span>
                            @endif

                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">

                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    Siti Aminah
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    Tenda · 1 Unit
                                </p>

                                <div class="mt-3 space-y-1 text-sm text-gray-600">
                                    <p>
                                        Tanggal Pinjam: 20 Desember 2026
                                    </p>
                                    <p>
                                        Tanggal Kembali: 21 Desember 2026
                                    </p>
                                    <p>
                                        Keperluan: Acara keluarga.
                                    </p>
                                </div>
                            </div>

                            @if (Auth::user()->role === 'seksi_kegiatan_humas')
                                <select
                                    class="w-36 shrink-0 rounded-lg border-gray-300 text-xs focus:border-blue-500 focus:ring-blue-500 sm:w-44">
                                    <option value="menunggu">Menunggu Persetujuan</option>
                                    <option value="disetujui">Disetujui</option>
                                    <option value="ditolak" selected>Ditolak</option>
                                </select>
                            @else
                                <span
                                    class="shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                    Ditolak
                                </span>
                            @endif

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>