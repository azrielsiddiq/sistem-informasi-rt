<nav class="bg-white border-b border-gray-200">

    <div class="hidden md:block">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between h-16">

                <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="text-xl font-bold text-blue-700">
                    Layanan Warga RT
                </a>

                <div class="flex items-center gap-8">

                    <a href="{{ route(Auth::user()->role . '.dashboard') }}"
                        class="text-sm font-medium transition
                        {{ request()->routeIs('*.dashboard') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                        Beranda
                    </a>

                    <a href="{{ route('layanan.index') }}"
                        class="text-sm font-medium transition
                        {{ request()->routeIs('layanan.*') && !request()->routeIs('layanan.informasi.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                        Layanan
                    </a>

                    <a href="{{ route('layanan.informasi.index') }}"
                        class="text-sm font-medium transition
                        {{ request()->routeIs('layanan.informasi.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                        Informasi
                    </a>

                    <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600">
                        Akun
                    </a>

                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">
                            Keluar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-gray-200 shadow-lg">

        <div class="grid grid-cols-4 h-16">

            <a href="{{ route(Auth::user()->role . '.dashboard') }}"
                class="flex flex-col items-center justify-center gap-1 transition
                {{ request()->routeIs('*.dashboard') ? 'text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6" />
                </svg>

                <span class="text-xs font-medium">Beranda</span>
            </a>

            <a href="{{ route('layanan.index') }}"
                class="flex flex-col items-center justify-center gap-1 transition
                {{ request()->routeIs('layanan.*') && !request()->routeIs('layanan.informasi.*') ? 'text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h6v6H4zM14 6h6v6h-6zM4 16h6v4H4zM14 16h6v4h-6z" />
                </svg>

                <span class="text-xs font-medium">Layanan</span>
            </a>

            <a href="{{ route('layanan.informasi.index') }}"
                class="flex flex-col items-center justify-center gap-1 transition
                {{ request()->routeIs('layanan.informasi.*') ? 'text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m2 4a2 2 0 004 0" />
                </svg>

                <span class="text-xs font-medium">Informasi</span>
            </a>

            <div class="relative flex items-center justify-center">

                <button type="button"
                    onclick="document.getElementById('mobile-account-menu').classList.toggle('hidden')"
                    class="flex flex-col items-center justify-center gap-1 text-gray-500 hover:text-blue-600">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>

                    <span class="text-xs font-medium">Akun</span>
                </button>

                <div id="mobile-account-menu"
                    class="hidden absolute bottom-16 right-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">

                    <div class="px-4 py-3 border-b border-gray-100">
                        <p class="text-sm font-semibold text-gray-800">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-xs text-gray-500">
                            Akun Pengguna
                        </p>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-50">
                        Profil Saya
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                            Keluar
                        </button>
                    </form>

                </div>

            </div>

        </div>
    </div>

</nav>