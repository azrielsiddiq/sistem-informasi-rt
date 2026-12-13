@props([
    'title' => 'Dashboard',
    'description' => 'Ringkasan informasi dan administrasi.',
])

<x-app-layout>

    {{-- Header --}}
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <div class="mb-5 flex items-center gap-2 text-sm">
                <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="text-gray-500 hover:text-blue-600">
                    Beranda
                </a>

                <span class="text-gray-400">/</span>

                <span class="font-medium text-gray-800">
                    {{ $title }}
                </span>
            </div>

            <div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800">
                    {{ $title }}
                </h2>

                <p class="text-sm md:text-base text-gray-500 mt-1">
                    {{ $description }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 md:py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
           
            {{ $slot }}

            <div class="mt-8 text-center pb-20 md:pb-4">
                <p class="text-xs text-gray-400">
                    © {{ date('Y') }} Layanan Warga RT.
                    Semua hak dilindungi.
                </p>
            </div>

        </div>
    </div>

</x-app-layout>
