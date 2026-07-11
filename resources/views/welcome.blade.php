<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RunFlow — Platform Manajemen Event Lari</title>
    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui'] },
                    colors: {
                        primary: { 50:'#eef4ff',100:'#dbeafe',200:'#bfdbfe',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',900:'#1e3a8a' },
                        accent: { 50:'#fff7ed',100:'#ffedd5',400:'#fb923c',500:'#f97316',600:'#ea580c' },
                        track: { 400:'#34d399',500:'#10b981' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased">

    {{-- Navbar --}}
    <nav class="fixed top-0 inset-x-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <x-runflow-logo size="sm" :href="route('home')" />
            <div class="flex items-center gap-3">
                @auth
                <a href="{{ auth()->user()->role === 'EO' ? route('eo.dashboard') : route('client.dashboard') }}"
                   class="text-sm font-semibold text-primary-600 hover:text-primary-700">Dashboard</a>
                @else
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-800">Masuk</a>
                <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-4 py-2 rounded-xl transition-colors shadow-sm shadow-primary-600/20">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="pt-28 pb-24 px-4 relative overflow-hidden" style="background: linear-gradient(155deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%);">
        <div class="absolute inset-0 opacity-[0.06]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-accent-500/20 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 -left-16 w-72 h-72 bg-track-500/15 rounded-full blur-[80px]"></div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <div class="flex justify-center mb-8">
                <x-runflow-logo size="lg" variant="light" :show-text="false" />
            </div>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-[1.1] tracking-tight mb-6">
                Wujudkan event lari<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-accent-400 to-orange-300">impian Anda</span>
            </h1>
            <p class="text-white/60 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                RunFlow menghubungkan Client dengan Event Organizer profesional.
                Kelola peserta, pantau progress, dan komunikasi — semua dari satu tempat.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('register') }}"
                   class="bg-white text-primary-700 hover:bg-primary-50 font-bold text-base px-8 py-3.5 rounded-xl transition-all shadow-lg shadow-black/10 hover:shadow-xl">
                    Mulai Gratis — Daftar Client
                </a>
                <a href="{{ route('login') }}"
                   class="bg-white/10 hover:bg-white/15 border border-white/20 text-white font-bold text-base px-8 py-3.5 rounded-xl transition-all">
                    Masuk ke Akun
                </a>
            </div>
        </div>
    </section>

    {{-- Value props (no fake stats) --}}
    <section class="py-14 bg-slate-50 border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="text-center sm:text-left bg-white rounded-2xl border border-slate-200 p-6">
                <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center mb-4 mx-auto sm:mx-0">
                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 mb-1">Satu Dashboard</h3>
                <p class="text-slate-500 text-sm">Event, peserta, progress, dan pesan — terintegrasi penuh.</p>
            </div>
            <div class="text-center sm:text-left bg-white rounded-2xl border border-slate-200 p-6">
                <div class="w-10 h-10 bg-accent-100 rounded-xl flex items-center justify-center mb-4 mx-auto sm:mx-0">
                    <svg class="w-5 h-5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 mb-1">Real-time Tracking</h3>
                <p class="text-slate-500 text-sm">Pantau tahapan penyelenggaraan event secara langsung.</p>
            </div>
            <div class="text-center sm:text-left bg-white rounded-2xl border border-slate-200 p-6">
                <div class="w-10 h-10 bg-track-400/20 rounded-xl flex items-center justify-center mb-4 mx-auto sm:mx-0">
                    <svg class="w-5 h-5 text-track-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="font-bold text-slate-900 mb-1">Client & EO Terhubung</h3>
                <p class="text-slate-500 text-sm">Komunikasi built-in per event, tanpa aplikasi lain.</p>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="py-20 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-14">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-3 tracking-tight">Semua yang Anda Butuhkan</h2>
                <p class="text-slate-500 text-lg max-w-2xl mx-auto">Dari pengajuan event hingga analisis data peserta, semuanya ada di RunFlow.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md hover:border-slate-300 transition-all">
                    <div class="w-11 h-11 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-1.5">Manajemen Event</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Buat event, upload TOR, definisikan kategori lomba & kuota, dan pantau semua dalam satu halaman.</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md hover:border-slate-300 transition-all">
                    <div class="w-11 h-11 bg-accent-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-1.5">Data Peserta Real-time</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Import peserta via CSV, lihat demografi gender & usia lewat grafik interaktif, filter per kategori lomba.</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md hover:border-slate-300 transition-all">
                    <div class="w-11 h-11 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-1.5">AI Analytics</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Tanya AI tentang performa event Anda. Dapatkan insight tentang tren pendaftaran dan rekomendasi strategi.</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md hover:border-slate-300 transition-all">
                    <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-1.5">Progress Tracking</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pantau 8+ tahapan penyelenggaraan dengan drag-and-drop. Buat template tahapan khusus event Anda.</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md hover:border-slate-300 transition-all">
                    <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-1.5">Komunikasi Langsung</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pesan built-in antara Client dan EO per event. Tidak perlu pindah ke aplikasi lain.</p>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md hover:border-slate-300 transition-all">
                    <div class="w-11 h-11 bg-indigo-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-1.5">Dashboard Analitik</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Grafik Pie Chart (gender) dan Bar Chart (usia) yang interaktif. Semua data dalam satu tampilan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20 px-4" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #312e81 100%);">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-3 tracking-tight">Siap Mulai?</h2>
            <p class="text-white/60 text-lg mb-8">Daftar gratis dan kelola event lari pertama Anda hari ini.</p>
            <a href="{{ route('register') }}"
               class="inline-block bg-white text-primary-700 hover:bg-primary-50 font-bold text-base px-10 py-4 rounded-xl transition-all shadow-lg shadow-black/10 hover:shadow-xl">
                Daftar Sekarang — Gratis
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-8 bg-slate-950 text-center">
        <div class="flex items-center justify-center mb-2">
            <x-runflow-logo size="sm" variant="light" :href="route('home')" />
        </div>
        <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} RunFlow. Platform Manajemen Event Lari Indonesia.</p>
    </footer>

</body>
</html>
