<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center py-8 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">

            <!-- Logo / Brand Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl gradient shadow-lg mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Buat Akun Gratis 🎉
                </h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Mulai kelola inventaris Anda dalam 2 menit
                </p>
            </div>

            <!-- Register Card -->
            {{-- <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 sm:p-8"> --}}

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <x-input-label for="name" :value="__('Nama Lengkap')" class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
                        <div class="mt-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <x-text-input id="name"
                                          class="block w-full pl-11 pr-4 py-3 rounded-xl border-gray-300 dark:border-gray-600
                                                 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                                 dark:bg-gray-700 dark:text-white transition"
                                          type="text"
                                          name="name"
                                          :value="old('name')"
                                          required
                                          autofocus
                                          autocomplete="name"
                                          placeholder="Contoh: Budi Santoso" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
                        <div class="mt-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <x-text-input id="email"
                                          class="block w-full pl-11 pr-4 py-3 rounded-xl border-gray-300 dark:border-gray-600
                                                 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                                 dark:bg-gray-700 dark:text-white transition"
                                          type="email"
                                          name="email"
                                          :value="old('email')"
                                          required
                                          autocomplete="username"
                                          placeholder="nama@email.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
                        <div class="mt-2 relative" x-data="{ show: false }">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <x-text-input id="password"
                                          class="block w-full pl-11 pr-12 py-3 rounded-xl border-gray-300 dark:border-gray-600
                                                 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                                 dark:bg-gray-700 dark:text-white transition"
                                          type="password"
                                          name="password"
                                          required
                                          autocomplete="new-password"
                                          placeholder="Minimal 8 karakter" />
                            <button type="button"
                                    @click="show = !show; $refs.passInput.type = show ? 'text' : 'password'"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition"
                                    x-ref="toggleBtn">
                                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />

                        <!-- Password Strength Hint -->
                        {{-- <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Gunakan kombinasi huruf, angka, dan simbol untuk keamanan lebih baik
                        </p> --}}
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-sm font-semibold text-gray-700 dark:text-gray-300" />
                        <div class="mt-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <x-text-input id="password_confirmation"
                                          class="block w-full pl-11 pr-4 py-3 rounded-xl border-gray-300 dark:border-gray-600
                                                 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                                 dark:bg-gray-700 dark:text-white transition"
                                          type="password"
                                          name="password_confirmation"
                                          required
                                          autocomplete="new-password"
                                          placeholder="Ulangi password" />
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm" />
                    </div>

                    {{-- <!-- Terms & Privacy -->
                    <div class="flex items-start">
                        <input id="terms" name="terms" type="checkbox" required
                               class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500
                                      dark:border-gray-600 dark:bg-gray-700 dark:focus:ring-offset-gray-800
                                      transition cursor-pointer">
                        <label for="terms" class="ms-2 text-sm text-gray-600 dark:text-gray-400">
                            Saya setuju dengan
                            <a href="#" class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 font-medium">Syarat & Ketentuan</a>
                            serta
                            <a href="#" class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 font-medium">Kebijakan Privasi</a>
                        </label>
                    </div> --}}

                    <!-- Submit Button -->
                    <div>
                        <x-primary-button class="w-full justify-center py-3 px-4 bg-gradient-to-r from-indigo-600 to-purple-600
                                               hover:from-indigo-700 hover:to-purple-700
                                               focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500
                                               rounded-xl font-semibold shadow-lg hover:shadow-xl
                                               transition-all duration-200 transform hover:-translate-y-0.5">
                            {{ __('Daftar Sekarang') }}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </x-primary-button>
                    </div>

                </form>

                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200 dark:border-gray-700"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400">
                            Sudah punya akun?
                        </span>
                    </div>
                </div>

                <!-- Login Link -->
                <a href="{{ route('login') }}"
                   class="block w-full text-center py-3 px-4 border border-gray-300 dark:border-gray-600 rounded-xl
                          hover:bg-gray-50 dark:hover:bg-gray-700 transition text-sm font-medium text-gray-700 dark:text-gray-300">
                    Masuk ke akun yang sudah ada
                </a>

            {{-- </div> --}}

            <!-- Trust Badges -->
            <div class="mt-6 flex items-center justify-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                <div class="flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Aman & Terenkripsi</span>
                </div>
                <div class="flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Batal kapan saja</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Alpine.js for password toggle (if not already loaded) -->
    @push('scripts')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endpush
</x-guest-layout>
