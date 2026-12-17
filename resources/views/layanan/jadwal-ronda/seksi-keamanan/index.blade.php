<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <x-flash-message />

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                        Jadwal Ronda
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Kelola jadwal ronda warga RT.
                    </p>
                </div>

                <a href="{{ route('seksi-keamanan.jadwal-ronda.tambah') }}"
                    class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                    + Tambah Jadwal
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Total Jadwal</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">{{ $totalJadwal }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Jadwal ronda terdaftar</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">Jumlah Regu</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">{{ $jumlahRegu }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Regu ronda terdaftar</p>
                </div>

            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100">

                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">
                        Daftar Jadwal Ronda
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Jadwal ronda warga lingkungan RT.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 font-medium">No</th>
                                <th class="px-5 py-3 font-medium">Hari</th>
                                <th class="px-5 py-3 font-medium">Anggota</th>
                                <th class="px-5 py-3 font-medium">Waktu</th>
                                <th class="px-5 py-3 font-medium text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse ($jadwals as $index => $jadwal)
                                <tr>
                                    <td class="px-5 py-4">{{ $index + 1 }}</td>
                                    <td class="px-5 py-4">{{ $jadwal->hari }}</td>
                                    <td class="px-5 py-4">{{ $jadwal->anggota }}</td>
                                    <td class="px-5 py-4">{{ $jadwal->waktu }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="{{ route('seksi-keamanan.jadwal-ronda.edit', $jadwal) }}"
                                                class="text-blue-600 hover:text-blue-800">Edit</a>
                                            <form method="POST" action="{{ route('seksi-keamanan.jadwal-ronda.destroy', $jadwal) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus jadwal ronda ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-6 text-center text-gray-500">
                                        Belum ada jadwal ronda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-gray-100">
                    <p class="text-xs text-gray-500">
                        Informasi: Jadwal ronda dapat berubah sesuai kesepakatan warga.
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
