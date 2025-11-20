<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Selamat Datang - ClinicCare</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('logo.jpeg') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 dark:text-gray-100">

<!-- Latar Belakang Gradien Halus -->
<div class="absolute inset-0 -z-10 h-full w-full bg-gradient-to-br from-indigo-50 via-white to-indigo-100"></div>

<div class="relative min-h-screen flex flex-col">

    <!-- Header -->
    <header class="w-full max-w-7xl mx-auto px-6 lg:px-8 py-6">
        <nav class="flex justify-between items-center">
            <a href="/" class="flex items-center space-x-3">
                <img src="{{ asset('rslogo.png') }}" alt="Logo Klinik" class="h-12 w-12 rounded-full shadow-lg">
                <span class="font-extrabold text-2xl text-indigo-700 tracking-wide">ClinicCare</span>
            </a>

            <div class="flex space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg px-5 py-2 font-medium text-white bg-indigo-600 shadow-md hover:bg-indigo-500 transform hover:-translate-y-0.5 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-5 py-2 font-medium text-indigo-700 hover:text-indigo-900 transition">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-lg px-5 py-2 font-medium text-white bg-indigo-600 shadow-md hover:bg-indigo-500 transform hover:-translate-y-0.5 transition">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <main class="flex-grow">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-32 text-center">
            <img src="{{ asset('rslogo.png') }}" alt="Logo Klinik" class="w-36 h-36 mx-auto mb-6 rounded-full shadow-xl animate-bounce-slow">
            <h1 class="text-5xl sm:text-6xl font-extrabold text-gray-900 mb-4">
                Solusi Cerdas untuk <span class="text-indigo-600">Kesehatan Anda</span>
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-gray-600 max-w-xl mx-auto">
                Pendaftaran online, jadwal dokter, dan sistem antrian <span class="font-medium">real-time</span>. Semua nyaman dalam satu genggaman.
            </p>
            <div class="mt-10 flex justify-center gap-6">
                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-xl shadow-lg font-semibold hover:bg-indigo-500 transform hover:-translate-y-1 transition">
                    Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="text-indigo-700 font-semibold hover:text-indigo-900 transition text-lg flex items-center gap-1">
                    Login <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- Fitur Card -->
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-24">
            <div class="text-center mb-12">
                <h2 class="text-base font-semibold text-indigo-600">Layanan Kami</h2>
                <p class="mt-2 text-4xl font-bold text-gray-900">Semua yang Anda Butuhkan untuk Berobat</p>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Kami mempermudah proses kunjungan Anda ke klinik, dari pendaftaran hingga selesai.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Card Example -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition">
                    <div class="flex items-center justify-center h-12 w-12 bg-indigo-600 rounded-full mb-4 text-white">
                        <!-- Ikon -->
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 19h14v2H5v-2z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Pendaftaran Online</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm">Daftar kunjungan, pilih poli, dan tentukan dokter Anda kapan saja, di mana saja.</p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition">
                    <div class="flex items-center justify-center h-12 w-12 bg-indigo-600 rounded-full mb-4 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4m-4 0v6m0-6h4"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Jadwal Dokter Real-time</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm">Lihat jadwal praktek dokter yang tersedia secara transparan sebelum mendaftar.</p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition">
                    <div class="flex items-center justify-center h-12 w-12 bg-indigo-600 rounded-full mb-4 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3M16 9l-3 3 3 3"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Pantau Antrian</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm">Dapatkan nomor antrian digital dan pantau status secara real-time.</p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition">
                    <div class="flex items-center justify-center h-12 w-12 bg-indigo-600 rounded-full mb-4 text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Riwayat Kunjungan</h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm">Semua riwayat kunjungan dan pendaftaran Anda tersimpan rapi di satu akun.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-7xl mx-auto px-6 lg:px-8 py-8 mt-12 border-t border-gray-200 dark:border-gray-700 text-center">
        <p class="text-sm text-gray-500 dark:text-gray-400">© {{ date('Y') }} ClinicCare. Dibuat dengan ❤️ oleh Tim Anda.</p>
    </footer>
</div>

</body>
</html>
