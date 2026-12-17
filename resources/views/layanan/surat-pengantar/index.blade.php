<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-24 md:pb-8">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

            <x-flash-message />

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Layanan Surat Pengantar
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Ajukan surat pengantar untuk keperluan administrasi warga.
                </p>
            </div>

            <div class="mb-6 rounded-xl border border-blue-100 bg-blue-50 p-4">
                <h2 class="font-semibold text-gray-800">
                    Informasi Layanan
                </h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Warga dapat mengajukan surat pengantar melalui formulir
                    di bawah ini. Pastikan data yang diisi sudah benar
                    dan sesuai dengan keperluan.
                </p>
            </div>

            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5">
                <h2 class="mb-4 text-lg font-semibold text-gray-800">
                    Jenis Surat Pengantar
                </h2>

                <div class="divide-y divide-gray-100">
                    <div class="py-3">
                        <h3 class="text-sm font-medium text-gray-800">
                            Surat Pengantar KTP
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Untuk keperluan pembuatan atau perubahan data KTP.
                        </p>
                    </div>

                    <div class="py-3">
                        <h3 class="text-sm font-medium text-gray-800">
                            Surat Pengantar Kartu Keluarga
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Untuk pembuatan, perubahan, atau pembaruan KK.
                        </p>
                    </div>

                    <div class="py-3">
                        <h3 class="text-sm font-medium text-gray-800">
                            Surat Keterangan Domisili
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Untuk keperluan keterangan tempat tinggal.
                        </p>
                    </div>

                    <div class="py-3">
                        <h3 class="text-sm font-medium text-gray-800">
                            Surat Keterangan Usaha
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Untuk keperluan administrasi usaha warga.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5">
                <h2 class="mb-3 text-lg font-semibold text-gray-800">
                    Persyaratan Pengajuan
                </h2>

                <ul class="list-inside list-disc space-y-2 text-sm text-gray-600">
                    <li>Merupakan warga yang terdaftar di lingkungan RT.</li>
                    <li>Mengisi data pengajuan dengan lengkap dan benar.</li>
                    <li>Melampirkan dokumen pendukung sesuai jenis surat.</li>
                    <li>Memastikan nomor WhatsApp dapat dihubungi.</li>
                </ul>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
                <div class="mb-6 border-b border-gray-100 pb-4">
                    <h2 class="text-lg font-semibold text-gray-800">
                        Form Pengajuan Surat
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Lengkapi formulir berikut untuk mengajukan surat pengantar.
                    </p>
                </div>

                <form action="{{ route('layanan.surat-pengantar.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Nama Lengkap
                            </label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', Auth::user()->name) }}"
                                placeholder="Masukkan nama lengkap"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                NIK
                            </label>
                            <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16"
                                placeholder="Masukkan NIK"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Nomor WhatsApp
                            </label>
                            <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                                placeholder="Masukkan nomor WhatsApp"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Jenis Surat
                            </label>
                            <select name="jenis_surat"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">Pilih jenis surat</option>
                                @foreach (['Surat Pengantar KTP', 'Surat Pengantar Kartu Keluarga', 'Surat Keterangan Domisili', 'Surat Keterangan Usaha', 'Lainnya'] as $jenis)
                                    <option value="{{ $jenis }}" @selected(old('jenis_surat') === $jenis)>{{ $jenis }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Keperluan Surat
                            </label>
                            <textarea name="keperluan" rows="3" placeholder="Jelaskan keperluan pembuatan surat..."
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('keperluan') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Dokumen Pendukung
                            </label>
                            <input type="file" name="dokumen_pendukung" accept=".pdf,.jpg,.jpeg,.png"
                                class="w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-200">
                            <p class="mt-2 text-xs text-gray-400">
                                Format file PDF, JPG, atau PNG.
                            </p>
                        </div>

                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                            Ajukan Surat
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
