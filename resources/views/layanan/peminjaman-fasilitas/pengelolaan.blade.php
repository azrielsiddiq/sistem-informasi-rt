<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            <x-flash-message />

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
                    @forelse ($peminjamans as $peminjaman)
                        <div class="rounded-lg border border-gray-200 p-4">

                            <div class="flex items-start justify-between gap-3">

                                <div>
                                    <h3 class="font-semibold text-gray-800">
                                        {{ $peminjaman->nama_peminjam }}
                                    </h3>

                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $peminjaman->fasilitas?->nama ?? '-' }} · {{ $peminjaman->jumlah }} Unit
                                    </p>

                                    <div class="mt-3 space-y-1 text-sm text-gray-600">
                                        <p>
                                            Tanggal Pinjam: {{ $peminjaman->tanggal_pinjam?->translatedFormat('d F Y') }}
                                        </p>
                                        <p>
                                            Tanggal Kembali: {{ $peminjaman->tanggal_kembali?->translatedFormat('d F Y') }}
                                        </p>
                                        <p>
                                            Keperluan: {{ $peminjaman->keperluan }}
                                        </p>
                                    </div>
                                </div>

                                @if (Auth::user()->role === 'seksi_kegiatan_humas')
                                    <form method="POST" action="{{ route('layanan.peminjaman-fasilitas.update-status', $peminjaman) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                            class="w-36 shrink-0 rounded-lg border-gray-300 text-xs focus:border-blue-500 focus:ring-blue-500 sm:w-44">
                                            <option value="menunggu" @selected($peminjaman->status === 'menunggu')>Menunggu Persetujuan</option>
                                            <option value="disetujui" @selected($peminjaman->status === 'disetujui')>Disetujui</option>
                                            <option value="ditolak" @selected($peminjaman->status === 'ditolak')>Ditolak</option>
                                            <option value="selesai" @selected($peminjaman->status === 'selesai')>Selesai</option>
                                        </select>
                                    </form>
                                @else
                                    @if ($peminjaman->status === 'disetujui')
                                        <span
                                            class="shrink-0 rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                            Disetujui
                                        </span>
                                    @elseif ($peminjaman->status === 'ditolak')
                                        <span
                                            class="shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                            Ditolak
                                        </span>
                                    @elseif ($peminjaman->status === 'selesai')
                                        <span
                                            class="shrink-0 rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                            Selesai
                                        </span>
                                    @else
                                        <span
                                            class="shrink-0 rounded-full bg-yellow-50 px-3 py-1 text-xs font-medium text-yellow-700">
                                            Menunggu
                                        </span>
                                    @endif
                                @endif

                            </div>
                        </div>
                    @empty
                        <div class="rounded-lg border border-gray-200 p-6 text-center text-sm text-gray-500">
                            Belum ada pengajuan peminjaman fasilitas.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
