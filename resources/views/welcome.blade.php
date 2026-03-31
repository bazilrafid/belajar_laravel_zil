<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kelola inventaris alat tulis dan buku dengan mudah, cepat, dan terorganisir.">

    <title>{{ config('app.name', 'InventoryApp') }} - Kelola Stok Dengan Mudah</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|plus-jakarta-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Fallback styles jika Vite tidak berjalan --}}
        <style>
            /* Minimal Tailwind fallback untuk layout dasar */
            body { font-family: 'Instrument Sans', system-ui, sans-serif; background: #fafafa; color: #1a1a1a; }
            .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
            .btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; border-radius: 0.75rem; font-weight: 500; transition: all 0.2s; }
            .btn-primary { background: #4f46e5; color: white; }
            .btn-primary:hover { background: #4338ca; }
            .btn-outline { border: 2px solid #4f46e5; color: #4f46e5; }
            .btn-outline:hover { background: #4f46e5; color: white; }
            .card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 14px rgba(0,0,0,0.08); }
            .gradient { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%); }
        </style>
    @endif

    <style>
        /* Custom animations & enhancements */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-float { animation: float 4s ease-in-out infinite; }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Gradient blob background */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
            z-index: 0;
        }
        .blob-1 { width: 400px; height: 400px; background: #818cf8; top: -100px; right: -100px; }
        .blob-2 { width: 300px; height: 300px; background: #c084fc; bottom: -50px; left: -50px; }

        /* Glass effect */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass {
            background: rgba(30, 30, 40, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Smooth scroll & focus */
        html { scroll-behavior: smooth; }
        :focus-visible { outline: 2px solid #6366f1; outline-offset: 2px; }
    </style>
</head>
<body class="dark bg-gray-950 text-gray-100 min-h-screen flex flex-col font-sans antialiased">

    <!-- Decorative Background Blobs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="blob blob-1 animate-pulse"></div>
        <div class="blob blob-2 animate-pulse" style="animation-delay: 1s;"></div>
    </div>

    <!-- Navigation -->
    <nav class="relative z-10 px-4 sm:px-6 lg:px-8 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Logo / Brand -->
            <a href="#" class="flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-xl gradient flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                    {{ config('app.name', 'InventoryApp') }}
                </span>
            </a>

            <!-- Auth Links -->
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="btn btn-primary shadow-md hover:shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-flex btn btn-outline">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="btn btn-primary shadow-md hover:shadow-lg">
                            Mulai Gratis
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @endif
                @endauth

                <!-- Mobile Menu Toggle (simplified) -->
                <button class="sm:hidden p-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-800 transition" aria-label="Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="relative z-10 flex-1">

        <!-- Hero Section -->
        <section class="px-4 sm:px-6 lg:px-8 py-12 sm:py-20 lg:py-28">
            <div class="max-w-7xl mx-auto text-center">

                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass mb-6 animate-fade-in-up">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">✨ Aplikasi Inventory Modern</span>
                </div>

                <!-- Headline -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight mb-6 animate-fade-in-up delay-100">
                    Kelola Stok <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 bg-clip-text text-transparent">Alat Tulis & Buku</span> <br class="hidden sm:block" />Dengan Lebih Cerdas
                </h1>

                <!-- Subheadline -->
                <p class="text-lg sm:text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto mb-10 animate-fade-in-up delay-200">
                    Pantau stok, catat transaksi, dan generate laporan dalam satu dashboard yang intuitif.
                    Hemat waktu, kurangi kesalahan, dan fokus pada hal yang penting.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16 animate-fade-in-up delay-300">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary px-8 py-4 text-lg shadow-xl hover:shadow-2xl hover:-translate-y-0.5 transition-all">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary px-8 py-4 text-lg shadow-xl hover:shadow-2xl hover:-translate-y-0.5 transition-all">
                            Coba Gratis Sekarang
                        </a>
                        <a href="#fitur" class="btn btn-outline px-8 py-4 text-lg">
                            Pelajari Selengkapnya
                        </a>
                    @endauth
                </div>

                <!-- Hero Visual / Mockup -->
                <div class="relative max-w-4xl mx-auto animate-float">
                    <div class="glass rounded-2xl sm:rounded-3xl p-2 sm:p-4 shadow-2xl">
                        <div class="bg-white dark:bg-gray-900 rounded-xl sm:rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-800">
                            <!-- Mockup Header -->
                            <div class="flex items-center gap-2 px-4 py-3 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
                                <div class="flex gap-1.5">
                                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                                </div>
                                <div class="flex-1 text-center text-xs text-gray-500 dark:text-gray-400 font-mono">dashboard.inventoryapp.id</div>
                            </div>
                            <!-- Mockup Content -->
                            <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <!-- Stat Card 1 -->
                                <div class="p-4 rounded-xl bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/30 dark:to-purple-900/30 border border-indigo-100 dark:border-indigo-800">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-800 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 dark:text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </div>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Item</span>
                                    </div>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white">1,248</p>
                                    <span class="text-xs text-green-600 dark:text-green-400">↑ 12% bulan ini</span>
                                </div>
                                <!-- Stat Card 2 -->
                                <div class="p-4 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-900/30 dark:to-teal-900/30 border border-emerald-100 dark:border-emerald-800">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-800 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600 dark:text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                        </div>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Buku</span>
                                    </div>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white">856</p>
                                    <span class="text-xs text-green-600 dark:text-green-400">↑ 8% bulan ini</span>
                                </div>
                                <!-- Stat Card 3 -->
                                <div class="p-4 rounded-xl bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/30 dark:to-orange-900/30 border border-amber-100 dark:border-amber-800">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-800 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 dark:text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Nilai Stok</span>
                                    </div>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white">Rp 45,2Jt</p>
                                    <span class="text-xs text-gray-500 dark:text-gray-500">terupdate hari ini</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Decorative elements -->
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-purple-400/30 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-indigo-400/30 rounded-full blur-2xl"></div>
                </div>

            </div>
        </section>

        <!-- Features Section -->
        <section id="fitur" class="px-4 sm:px-6 lg:px-8 py-16 sm:py-24 bg-white/50 dark:bg-gray-900/50">
            <div class="max-w-7xl mx-auto">

                <div class="text-center mb-16">
                    <h2 class="text-3xl sm:text-4xl font-bold mb-4">Fitur Unggulan</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                        Semua yang kamu butuhkan untuk mengelola inventaris dengan efisien, dalam satu platform.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">

                    <!-- Feature 1 -->
                    <div class="card group hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">Manajemen Stok Real-time</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Pantau stok masuk & keluar secara live. Dapatkan notifikasi otomatis saat stok menipis.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="card group hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">Laporan & Analytics</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Generate laporan bulanan, tren penggunaan, dan insight berharga untuk pengambilan keputusan.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="card group hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">Export & Backup Data</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Export data ke Excel/PDF dengan satu klik. Backup otomatis ke cloud untuk keamanan ekstra.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="card group hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-xl bg-pink-100 dark:bg-pink-900/50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600 dark:text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">Multi-User Access</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Kelola tim dengan role-based access. Admin, staff, dan viewer dengan permission yang jelas.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="card group hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-xl bg-cyan-100 dark:bg-cyan-900/50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-cyan-600 dark:text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">Dukungan Penuh</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Tim support siap membantu via chat, email, atau video call. Dokumentasi lengkap & tutorial video.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="card group hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="w-12 h-12 rounded-xl bg-violet-100 dark:bg-violet-900/50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-2">Keamanan Terjamin</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Data dienkripsi end-to-end, autentikasi 2FA, dan audit log untuk melacak semua aktivitas.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="max-w-4xl mx-auto text-center">
                <div class="gradient rounded-3xl p-8 sm:p-12 text-white shadow-2xl">
                    <h2 class="text-3xl sm:text-4xl font-bold mb-4">Siap Mengelola Stok Dengan Lebih Baik?</h2>
                    <p class="text-lg text-white/90 mb-8 max-w-2xl mx-auto">
                        Bergabunglah dengan ratusan pengguna yang sudah merasakan kemudahan mengelola inventaris.
                        Gratis selamanya untuk fitur dasar.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-gray-100 transition shadow-lg">
                                Buka Dashboard Sekarang
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-gray-100 transition shadow-lg">
                                Daftar Gratis
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white/20 text-white font-semibold rounded-xl hover:bg-white/30 transition border border-white/30">
                                Sudah punya akun? Masuk
                            </a>
                        @endauth
                    </div>
                    <p class="mt-6 text-sm text-white/70">
                        🔒 Tidak perlu kartu kredit • 🚀 Setup dalam 2 menit • 🔄 Batal kapan saja
                    </p>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="relative z-10 px-4 sm:px-6 lg:px-8 py-8 border-t border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-600 dark:text-gray-400">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'InventoryApp') }}. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="#" class="hover:text-gray-900 dark:hover:text-gray-200 transition">Privacy</a>
                <a href="#" class="hover:text-gray-900 dark:hover:text-gray-200 transition">Terms</a>
                <a href="#" class="hover:text-gray-900 dark:hover:text-gray-200 transition">Contact</a>
            </div>
        </div>
    </footer>

    <!-- Optional: Simple JS for scroll animations -->
    @push('scripts')
    <script>
        // Simple fade-in on scroll (progressive enhancement)
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(16px)';
                card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                observer.observe(card);
            });
        });
    </script>
    @endpush

</body>
</html>
