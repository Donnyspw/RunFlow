<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RunFlow — Platform Manajemen Event Lari</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
                    colors: {
                        primary: { 50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',900:'#1e3a8a' },
                        accent: { 50:'#fff7ed',100:'#ffedd5',500:'#f97316',600:'#ea580c' }
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        body { @apply font-sans antialiased; }
    </style>
</head>
<body class="bg-white text-gray-900">

    {{-- Navbar --}}
    <nav class="fixed top-0 inset-x-0 z-50 bg-white/90 backdrop-blur border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                    <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:1.125rem;height:1.125rem;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="font-extrabold text-xl text-gray-900">RunFlow</span>
            </div>
            <div class="flex items-center gap-3">
                @auth
                <a href="{{ auth()->user()->role === 'EO' ? route('eo.dashboard') : route('client.dashboard') }}"
                   class="text-sm font-semibold text-primary-600 hover:text-primary-700">Dashboard</a>
                @else
                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-800">Masuk</a>
                <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-4 py-2 rounded-lg transition-colors">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="pt-28 pb-20 px-4 bg-gradient-to-br from-primary-700 via-primary-600 to-indigo-700 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -translate-y-1/2 translate-x-1/4"></div>
            <div class="absolute bottom-0 left-0 w-80 h-80 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-white text-xs font-semibold px-4 py-2 rounded-full mb-6">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                Platform Manajemen Event Lari #1 Indonesia
            </span>
            <h1 class="text-5xl md:text-6xl font-black text-white leading-tight mb-6">
                Wujudkan Event Lari<br>
                <span class="text-accent-400">Impian Anda</span>
            </h1>
            <p class="text-primary-200 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                RunFlow menghubungkan penyelenggara event (Client) dengan Event Organizer profesional.
                Kelola peserta, pantau progress, dan analisis data event dari satu dashboard terpadu.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}"
                   class="bg-white text-primary-700 hover:bg-primary-50 font-bold text-base px-8 py-3.5 rounded-xl transition-all shadow-lg hover:shadow-xl">
                    Mulai Gratis — Daftar Client
                </a>
                <a href="{{ route('login') }}"
                   class="bg-white/15 hover:bg-white/25 border border-white/30 text-white font-bold text-base px-8 py-3.5 rounded-xl transition-all">
                    Masuk ke Akun
                </a>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="py-12 bg-gray-50 border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 grid grid-cols-3 gap-8 text-center">
            <div>
                <div class="text-4xl font-black text-primary-600">100+</div>
                <div class="text-gray-500 text-sm mt-1">Event Berhasil</div>
            </div>
            <div>
                <div class="text-4xl font-black text-accent-500">50K+</div>
                <div class="text-gray-500 text-sm mt-1">Peserta Terdaftar</div>
            </div>
            <div>
                <div class="text-4xl font-black text-green-500">98%</div>
                <div class="text-gray-500 text-sm mt-1">Kepuasan Client</div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="py-20 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black text-gray-900 mb-4">Semua yang Anda Butuhkan</h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">Dari pengajuan event hingga analisis data peserta, semuanya ada di RunFlow.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white border border-gray-200 rounded-2xl p-7 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Manajemen Event</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Buat event, upload TOR, definisikan kategori lomba & kuota, dan pantau semua dalam satu halaman.</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-7 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-accent-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Data Peserta Real-time</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Import peserta via CSV, lihat demografi gender & usia lewat grafik interaktif, filter per kategori lomba.</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-7 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">AI Analytics</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Tanya AI tentang performa event Anda. Dapatkan insight tentang tren pendaftaran dan rekomendasi strategi.</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-7 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Progress Tracking</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Pantau 8+ tahapan penyelenggaraan dengan drag-and-drop. Buat template tahapan khusus event Anda.</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-7 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Komunikasi Langsung</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Pesan built-in antara Client dan EO per event. Tidak perlu pindah ke aplikasi lain.</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl p-7 hover:shadow-lg transition-shadow">
                    <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Dashboard Analitik</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Grafik Pie Chart (gender) dan Bar Chart (usia) yang interaktif. Semua data dalam satu tampilan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20 px-4 bg-gradient-to-r from-primary-600 to-indigo-600">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-4xl font-black text-white mb-4">Siap Mulai?</h2>
            <p class="text-primary-200 text-lg mb-8">Daftar gratis dan kelola event lari pertama Anda hari ini.</p>
            <a href="{{ route('register') }}"
               class="inline-block bg-white text-primary-700 hover:bg-primary-50 font-bold text-base px-10 py-4 rounded-xl transition-all shadow-lg hover:shadow-xl">
                Daftar Sekarang — Gratis
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-8 bg-gray-900 text-center">
        <div class="flex items-center justify-center gap-2.5 mb-2">
            <div class="w-6 h-6 bg-primary-600 rounded-md flex items-center justify-center">
                <svg class="text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:0.875rem;height:0.875rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <span class="font-bold text-white">RunFlow</span>
        </div>
        <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} RunFlow. Platform Manajemen Event Lari Indonesia.</p>
    </footer>

</body>
</html>
