
<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4 py-10">

        <div class="w-full max-w-md">
            <div class="text-center mb-8">

                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-2xl mb-4">
                    <svg class="w-9 h-9 text-blue-700" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6" />
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-gray-800">
                    Layanan Warga RT
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Sistem Informasi dan Pelayanan Warga
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">

                <div class="mb-7">
                    <h2 class="text-xl font-bold text-gray-800">
                        Selamat Datang
                    </h2>

                    <p class="text-sm text-gray-500 mt-2">
                        Silakan masuk menggunakan akun Anda.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Masukkan email Anda"
                            class="block w-full rounded-xl border-gray-300 shadow-sm
                            focus:border-blue-500 focus:ring-blue-500 text-sm">

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mt-5">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password Anda"
                            class="block w-full rounded-xl border-gray-300 shadow-sm
                            focus:border-blue-500 focus:ring-blue-500 text-sm">

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 mt-5">

                        <label for="remember_me" class="inline-flex items-center">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">

                            <span class="ms-2 text-sm text-gray-600">
                                Ingat saya
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                Lupa password?
                            </a>
                        @endif

                    </div>

                    <button
                        type="submit"
                        class="w-full mt-7 py-3 px-4 bg-blue-700 hover:bg-blue-800
                        text-white text-sm font-semibold rounded-xl
                        transition duration-200 shadow-sm">
                        Masuk
                    </button>
                </form>
            </div>

            <p class="text-center text-xs text-gray-400 mt-7">
                © {{ date('Y') }} Layanan Warga RT. Semua hak dilindungi.
            </p>

        </div>

    </div>

</x-guest-layout>
