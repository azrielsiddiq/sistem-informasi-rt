<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-6 pb-24 md:pb-8" x-data="{ openModal: false, selected: null }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <x-flash-message />

            <div class="mb-6">
                <h1 class="text-xl font-bold text-gray-800">
                    Pengelolaan Surat Pengantar
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola dan periksa pengajuan surat pengantar dari warga.
                </p>
            </div>

            <div class="mb-6 grid grid-cols-2 gap-3 md:grid-cols-4">

                <div class="rounded-lg border bg-white p-4">
                    <p class="text-sm text-gray-500">Total Pengajuan</p>
                    <h2 class="mt-2 text-2xl font-bold text-gray-800">{{ $totalPengajuan }}</h2>
                </div>

                <div class="rounded-lg border bg-white p-4">
                    <p class="text-sm text-gray-500">Menunggu</p>
                    <h2 class="mt-2 text-2xl font-bold text-yellow-600">{{ $menunggu }}</h2>
                </div>

                <div class="rounded-lg border bg-white p-4">
                    <p class="text-sm text-gray-500">Disetujui</p>
                    <h2 class="mt-2 text-2xl font-bold text-green-600">{{ $disetujui }}</h2>
                </div>

                <div class="rounded-lg border bg-white p-4">
                    <p class="text-sm text-gray-500">Ditolak</p>
                    <h2 class="mt-2 text-2xl font-bold text-red-600">{{ $ditolak }}</h2>
                </div>

            </div>

            <div class="overflow-hidden rounded-lg border bg-white">

                <div class="border-b p-4">
                    <h2 class="font-semibold text-gray-800">
                        Daftar Pengajuan Surat
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Pengajuan surat yang dikirim oleh warga.
                    </p>
                </div>

                <div class="divide-y">
                    @forelse ($surats as $surat)
                        @php
                            $payload = [
                                'id' => $surat->id,
                                'action' => route('ketua-rt.surat-pengantar.update-status', $surat),
                                'nama_lengkap' => $surat->nama_lengkap,
                                'nik' => $surat->nik,
                                'no_whatsapp' => $surat->no_whatsapp,
                                'jenis_surat' => $surat->jenis_surat,
                                'keperluan' => $surat->keperluan,
                                'status' => $surat->status,
                                'catatan_admin' => $surat->catatan_admin,
                                'dokumen_url' => $surat->dokumen_pendukung ? asset('storage/' . $surat->dokumen_pendukung) : null,
                                'tanggal' => $surat->created_at?->translatedFormat('d F Y'),
                            ];
                        @endphp
                        <div class="p-4">
                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                <div>
                                    <h3 class="font-semibold text-gray-800">
                                        {{ $surat->nama_lengkap }}
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-600">
                                        {{ $surat->jenis_surat }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $surat->created_at?->translatedFormat('d F Y') }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($surat->status === 'Disetujui')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Disetujui
                                        </span>
                                        <button type="button"
                                            data-payload="{{ json_encode($payload) }}"
                                            @click="selected = JSON.parse($el.dataset.payload); openModal = true"
                                            class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            Lihat
                                        </button>
                                    @elseif ($surat->status === 'Ditolak')
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                            Ditolak
                                        </span>
                                        <button type="button"
                                            data-payload="{{ json_encode($payload) }}"
                                            @click="selected = JSON.parse($el.dataset.payload); openModal = true"
                                            class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            Lihat
                                        </button>
                                    @else
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                            Menunggu
                                        </span>
                                        <button type="button"
                                            data-payload="{{ json_encode($payload) }}"
                                            @click="selected = JSON.parse($el.dataset.payload); openModal = true"
                                            class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                                            Periksa
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-sm text-gray-500">
                            Belum ada pengajuan surat pengantar.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <div x-show="openModal" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="openModal = false" class="w-full max-w-lg rounded-xl bg-white p-6 shadow-lg">
                <div class="flex items-center justify-between border-b pb-3">
                    <h3 class="text-lg font-semibold text-gray-800">Detail Pengajuan Surat</h3>
                    <button type="button" @click="openModal = false" class="text-gray-400 hover:text-gray-600">✕</button>
                </div>

                <template x-if="selected">
                    <div class="mt-4 space-y-3 text-sm">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-gray-500">Nama Pemohon</p>
                                <p class="font-medium text-gray-800" x-text="selected.nama_lengkap"></p>
                            </div>
                            <div>
                                <p class="text-gray-500">NIK</p>
                                <p class="font-medium text-gray-800" x-text="selected.nik"></p>
                            </div>
                            <div>
                                <p class="text-gray-500">WhatsApp</p>
                                <p class="font-medium text-gray-800" x-text="selected.no_whatsapp"></p>
                            </div>
                            <div>
                                <p class="text-gray-500">Jenis Surat</p>
                                <p class="font-medium text-gray-800" x-text="selected.jenis_surat"></p>
                            </div>
                        </div>

                        <div>
                            <p class="text-gray-500">Keperluan</p>
                            <p class="text-gray-800" x-text="selected.keperluan"></p>
                        </div>

                        <template x-if="selected.dokumen_url">
                            <div>
                                <p class="text-gray-500">Dokumen Pendukung</p>
                                <a :href="selected.dokumen_url" target="_blank" class="text-blue-600 hover:underline">
                                    Lihat Dokumen
                                </a>
                            </div>
                        </template>

                        <form :action="selected.action" method="POST" class="pt-3 border-t space-y-3">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" x-model="selected.status"
                                    class="w-full rounded-lg border-gray-300 text-sm">
                                    <option value="Menunggu">Menunggu</option>
                                    <option value="Disetujui">Disetujui</option>
                                    <option value="Ditolak">Ditolak</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                                <textarea name="catatan_admin" rows="2" x-model="selected.catatan_admin"
                                    class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                            </div>

                            <div class="flex justify-end gap-2 pt-2">
                                <button type="button" @click="openModal = false"
                                    class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    Tutup
                                </button>
                                <button type="submit"
                                    class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
                                    Simpan Status
                                </button>
                            </div>
                        </form>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-app-layout>
