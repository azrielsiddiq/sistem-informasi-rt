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

            <div class="mb-5">
                <input type="text" placeholder="Cari nama usaha atau produk..."
                    class="w-full rounded-xl border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="space-y-5">

                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">

                    <div class="p-5">
                        <span class="text-xs bg-orange-50 text-orange-600 px-3 py-1 rounded-full">
                            Makanan
                        </span>

                        <h2 class="font-bold text-lg text-gray-800 mt-3">
                            Warung Makan Bu Siti
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Pemilik: Siti Aminah
                        </p>

                        <div class="border-t border-gray-100 mt-4 pt-4">
                            <h3 class="text-sm font-semibold text-gray-800 mb-3">
                                Daftar Menu
                            </h3>

                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Nasi Goreng</span>
                                    <span class="font-medium text-gray-800">Rp15.000</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Mie Goreng</span>
                                    <span class="font-medium text-gray-800">Rp13.000</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Ayam Geprek</span>
                                    <span class="font-medium text-gray-800">Rp17.000</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 mt-4 pt-4 space-y-3 text-sm">

                            <div class="flex gap-3">
                                <span>📍</span>
                                <p class="text-gray-600">
                                    Jl. Melati No. 10, RT 01 / RW 05
                                </p>
                            </div>

                            <div class="flex gap-3">
                                <span>🕒</span>
                                <p class="text-gray-600">
                                    08.00 – 21.00 WIB
                                </p>
                            </div>

                            <div class="flex gap-3">
                                <span>📞</span>
                                <p class="text-gray-600">
                                    0812-0000-0001
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-5">
                            <a href="https://www.google.com/maps/search/?api=1&query=Warung+Makan+Bu+Siti"
                                target="_blank"
                                class="text-center bg-blue-50 text-blue-600 hover:bg-blue-100 py-3 rounded-xl text-sm font-semibold">
                                Lihat Maps
                            </a>

                            <a href="https://wa.me/6281200000001" target="_blank"
                                class="text-center bg-green-50 text-green-600 hover:bg-green-100 py-3 rounded-xl text-sm font-semibold">
                                WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>