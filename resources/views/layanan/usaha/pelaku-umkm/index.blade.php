<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Jualan Saya
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi usaha dan produk yang kamu jual.
                </p>
            </div>

            <a href="{{ route('pelaku-umkm.usaha.edit') }}"
                class="inline-flex justify-center px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                Edit Jualan
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 mb-5">
            <h3 class="font-semibold text-gray-800 mb-4">
                Informasi Usaha
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">

                <div>
                    <p class="text-gray-500">Nama Usaha</p>
                    <p class="font-medium text-gray-800 mt-1">Kedai Berkah</p>
                </div>

                <div>
                    <p class="text-gray-500">Nama Pemilik</p>
                    <p class="font-medium text-gray-800 mt-1">Budi Santoso</p>
                </div>

                <div>
                    <p class="text-gray-500">Kategori Usaha</p>
                    <p class="font-medium text-gray-800 mt-1">Makanan dan Minuman</p>
                </div>

                <div>
                    <p class="text-gray-500">Nomor WhatsApp</p>
                    <p class="font-medium text-gray-800 mt-1">081234567890</p>
                </div>

                <div>
                    <p class="text-gray-500">Alamat Usaha</p>
                    <p class="font-medium text-gray-800 mt-1">Jl. Melati No. 10, RT 05</p>
                </div>

                <div>
                    <p class="text-gray-500">Jam Operasional</p>
                    <p class="font-medium text-gray-800 mt-1">08.00 - 21.00 WIB</p>
                </div>

            </div>

            <div class="mt-5 pt-4 border-t border-gray-100">
                <p class="text-gray-500 text-sm">Lokasi Google Maps</p>
                <a href="#" class="text-sm text-blue-600 hover:underline mt-1 inline-block">
                    Lihat Lokasi Usaha
                </a>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-semibold text-gray-800 mb-4">
                Daftar Produk
            </h3>

            <div class="divide-y divide-gray-100">

                <div class="flex items-center justify-between py-4">
                    <div>
                        <p class="font-medium text-gray-800">Mie Ayam</p>
                        <p class="text-sm text-gray-500 mt-1">Makanan</p>
                    </div>
                    <p class="text-sm font-medium text-gray-800">Rp12.000</p>
                </div>

                <div class="flex items-center justify-between py-4">
                    <div>
                        <p class="font-medium text-gray-800">Nasi Goreng</p>
                        <p class="text-sm text-gray-500 mt-1">Makanan</p>
                    </div>
                    <p class="text-sm font-medium text-gray-800">Rp15.000</p>
                </div>

                <div class="flex items-center justify-between py-4">
                    <div>
                        <p class="font-medium text-gray-800">Es Teh Manis</p>
                        <p class="text-sm text-gray-500 mt-1">Minuman</p>
                    </div>
                    <p class="text-sm font-medium text-gray-800">Rp5.000</p>
                </div>

            </div>
        </div>

    </div>
</x-app-layout>