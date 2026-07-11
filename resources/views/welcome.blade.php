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
                        primary: { 50:'#eef4ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a',950:'#0f172a' },
                        accent: { 50:'#fff7ed',100:'#ffedd5',400:'#fb923c',500:'#f97316',600:'#ea580c' },
                        track: { 400:'#34d399',500:'#10b981',600:'#059669' }
                    },
                    boxShadow: {
                        'auth-lg': '0 0 0 1px rgba(15,23,42,.05), 0 4px 8px rgba(15,23,42,.04), 0 24px 64px rgba(15,23,42,.10)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        html { scroll-behavior: smooth; }

        .auth-grid {
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 56px 56px;
        }

        .editorial-label {
            letter-spacing: 0.18em;
        }

        .lane-panel { display: none; }
        .lane-panel.active { display: block; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased">

    {{-- Navbar --}}
    <nav class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <x-runflow-logo size="sm" :href="route('home')" />
            <div class="hidden md:flex items-center gap-8">
                <a href="#cara-kerja" class="text-sm font-medium text-slate-500 hover:text-primary-600 transition-colors">Cara Kerja</a>
                <a href="#dua-lane" class="text-sm font-medium text-slate-500 hover:text-primary-600 transition-colors">Client & EO</a>
                <a href="#fitur" class="text-sm font-medium text-slate-500 hover:text-primary-600 transition-colors">Fitur</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                <a href="{{ auth()->user()->role === 'EO' ? route('eo.dashboard') : route('client.dashboard') }}"
                   class="text-sm font-semibold text-primary-600 hover:text-primary-700">Dashboard</a>
                @else
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-800">Masuk</a>
                <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm px-4 py-2 rounded-xl transition-colors">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero — editorial asymmetric --}}
    <section class="relative overflow-hidden pt-24 pb-16 lg:pb-20 lg:pt-28" style="background: linear-gradient(155deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%);">
        <div class="absolute inset-0 auth-grid pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                {{-- Copy --}}
                <div class="pt-4 lg:pt-8">
                    <p class="editorial-label text-[11px] font-bold text-accent-400 uppercase mb-5">
                        Backoffice event lari Indonesia
                    </p>
                    <h1 class="text-[2.5rem] sm:text-5xl lg:text-[3.25rem] font-extrabold text-white leading-[1.08] tracking-tight">
                        Satu dashboard.<br>
                        Satu EO.<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-accent-400 to-orange-300">Satu finish line.</span>
                    </h1>
                    <p class="mt-6 text-white/55 text-base sm:text-lg leading-relaxed max-w-md">
                        RunFlow menghubungkan Client dan Event Organizer — dari upload TOR sampai race day, semua ter-track.
                    </p>
                    <div class="mt-9 flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('register') }}"
                           class="inline-flex justify-center items-center bg-white text-primary-700 hover:bg-primary-50 font-bold text-sm px-7 py-3.5 rounded-xl transition-all shadow-lg shadow-black/15">
                            Ajukan Event Pertama
                        </a>
                        <a href="{{ route('login') }}"
                           class="inline-flex justify-center items-center border border-white/20 text-white/90 hover:bg-white/10 font-semibold text-sm px-7 py-3.5 rounded-xl transition-all">
                            Masuk ke Akun
                        </a>
                    </div>
                </div>

                {{-- Product mock --}}
                <div class="relative lg:pl-4">
                    <div class="absolute -inset-4 bg-white/5 rounded-3xl blur-2xl pointer-events-none"></div>
                    <div class="relative rotate-0 sm:rotate-[-1.5deg] hover:rotate-0 transition-transform duration-500">
                        <div class="bg-slate-100 rounded-2xl p-2 shadow-auth-lg border border-white/10">
                            {{-- Browser chrome --}}
                            <div class="bg-white rounded-xl overflow-hidden border border-slate-200">
                                <div class="flex items-center gap-2 px-4 py-2.5 border-b border-slate-100 bg-slate-50">
                                    <span class="w-2.5 h-2.5 rounded-full bg-red-400/80"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-track-400/80"></span>
                                    <span class="ml-3 text-[10px] text-slate-400 font-medium">runflow.app/client/dashboard</span>
                                </div>
                                <div class="p-4 space-y-3 bg-gray-50">
                                    {{-- Welcome banner --}}
                                    <div class="rounded-xl bg-gradient-to-r from-primary-600 to-primary-700 px-4 py-3 flex items-center justify-between">
                                        <div>
                                            <p class="text-white/70 text-[10px] font-medium">Selamat datang kembali</p>
                                            <p class="text-white text-sm font-extrabold">PT BUMN Energi</p>
                                        </div>
                                        <span class="text-[10px] bg-white text-primary-700 font-bold px-2.5 py-1 rounded-lg">+ Event</span>
                                    </div>
                                    {{-- Stat row --}}
                                    <div class="grid grid-cols-4 gap-2">
                                        <div class="bg-white border border-slate-200 rounded-lg p-2.5 ring-2 ring-primary-200">
                                            <p class="text-lg font-extrabold text-slate-900 leading-none">4</p>
                                            <p class="text-[9px] text-slate-400 mt-0.5">Total</p>
                                        </div>
                                        <div class="bg-white border border-slate-200 rounded-lg p-2.5">
                                            <p class="text-lg font-extrabold text-amber-500 leading-none">1</p>
                                            <p class="text-[9px] text-slate-400 mt-0.5">Pending</p>
                                        </div>
                                        <div class="bg-white border border-slate-200 rounded-lg p-2.5">
                                            <p class="text-lg font-extrabold text-primary-500 leading-none">2</p>
                                            <p class="text-[9px] text-slate-400 mt-0.5">Berjalan</p>
                                        </div>
                                        <div class="bg-white border border-slate-200 rounded-lg p-2.5">
                                            <p class="text-lg font-extrabold text-track-500 leading-none">1</p>
                                            <p class="text-[9px] text-slate-400 mt-0.5">Selesai</p>
                                        </div>
                                    </div>
                                    {{-- Event row --}}
                                    <div class="bg-white border border-slate-200 rounded-lg p-3">
                                        <div class="flex items-center justify-between mb-2">
                                            <p class="text-xs font-bold text-slate-800">Jakarta Corporate Run 2026</p>
                                            <span class="text-[9px] font-semibold text-primary-600 bg-primary-50 px-2 py-0.5 rounded-full">In Progress</span>
                                        </div>
                                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full w-3/5 bg-gradient-to-r from-primary-500 to-track-400 rounded-full"></div>
                                        </div>
                                        <p class="text-[9px] text-slate-400 mt-1.5">5 dari 8 tahapan selesai</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Pull quote --}}
    <section class="py-14 bg-slate-50 border-y border-slate-200">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <blockquote class="border-l-4 border-primary-600 pl-6 sm:pl-8">
                <p class="text-xl sm:text-2xl font-medium text-slate-800 leading-relaxed italic">
                    "Dulu progress event kami spread di 4 WhatsApp group. Sekarang cukup buka RunFlow."
                </p>
                <footer class="mt-5 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-bold text-sm">B</div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">PIC Corporate Run</p>
                        <p class="text-xs text-slate-500">Client BUMN · Jakarta</p>
                    </div>
                </footer>
            </blockquote>
        </div>
    </section>

    {{-- Cara kerja — timeline --}}
    <section id="cara-kerja" class="py-20 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto">
            <p class="editorial-label text-[11px] font-bold text-accent-500 uppercase mb-3">Cara Kerja</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-14 max-w-lg">
                Dari TOR upload sampai race day
            </h2>

            <div class="grid md:grid-cols-3 gap-8 md:gap-6 relative">
                <div class="hidden md:block absolute top-8 left-[16.67%] right-[16.67%] h-px bg-primary-200"></div>

                <div class="relative">
                    <div class="w-16 h-16 rounded-2xl bg-primary-600 text-white flex items-center justify-center text-2xl font-extrabold mb-5 shadow-md shadow-primary-600/20">01</div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Client ajukan</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Buat event, upload TOR, tentukan kategori lomba dan kuota peserta. EO langsung menerima notifikasi.</p>
                </div>
                <div class="relative">
                    <div class="w-16 h-16 rounded-2xl bg-white border-2 border-primary-600 text-primary-600 flex items-center justify-center text-2xl font-extrabold mb-5">02</div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">EO proses</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Kelola tahapan dengan drag-and-drop, update progress, dan komunikasi langsung dengan Client per event.</p>
                </div>
                <div class="relative">
                    <div class="w-16 h-16 rounded-2xl bg-white border-2 border-primary-200 text-primary-400 flex items-center justify-center text-2xl font-extrabold mb-5">03</div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Race day siap</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Import peserta via CSV, pantau demografi real-time, dan pastikan semua tahapan selesai sebelum hari-H.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Dua lane — Client vs EO --}}
    <section id="dua-lane" class="py-20 px-4 sm:px-6 bg-primary-50/60 border-y border-primary-100">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10">
                <div>
                    <p class="editorial-label text-[11px] font-bold text-accent-500 uppercase mb-3">Dua Lane</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Satu platform, dua peran</h2>
                </div>
                <div class="inline-flex bg-white border border-slate-200 rounded-xl p-1 self-start lg:self-auto" role="tablist">
                    <button type="button" role="tab" aria-selected="true" data-lane="client"
                        class="lane-tab px-5 py-2 rounded-lg text-sm font-bold transition-all bg-primary-600 text-white shadow-sm">
                        Client
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-lane="eo"
                        class="lane-tab px-5 py-2 rounded-lg text-sm font-bold transition-all text-slate-500 hover:text-slate-800">
                        Event Organizer
                    </button>
                </div>
            </div>

            {{-- Client panel --}}
            <div id="panel-client" class="lane-panel active">
                <div class="grid lg:grid-cols-2 gap-10 items-center">
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-4">Ajukan, pantau, komunikasi</h3>
                        <p class="text-slate-500 leading-relaxed mb-6">Sebagai Client, Anda mengajukan event lari dan memantau setiap tahapan tanpa perlu mengejar EO lewat chat terpisah.</p>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <svg class="w-5 h-5 text-track-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Buat event & upload dokumen TOR
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <svg class="w-5 h-5 text-track-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Lihat progress penyelenggaraan real-time
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <svg class="w-5 h-5 text-track-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Chat langsung dengan EO per event
                            </li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-auth-lg p-4">
                        <div class="rounded-xl bg-gradient-to-r from-primary-600 to-primary-700 px-4 py-3 mb-3">
                            <p class="text-white/70 text-[10px]">Dashboard Client</p>
                            <p class="text-white text-sm font-extrabold">Event Saya</p>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50/50">
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">Jakarta Corporate Run</p>
                                    <div class="mt-1.5 h-1 bg-slate-200 rounded-full overflow-hidden">
                                        <div class="h-full w-[62%] bg-primary-500 rounded-full"></div>
                                    </div>
                                </div>
                                <span class="text-[9px] font-semibold text-primary-600 shrink-0">In Progress</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50/50">
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">Bandung Fun Run</p>
                                    <div class="mt-1.5 h-1 bg-slate-200 rounded-full overflow-hidden">
                                        <div class="h-full w-[10%] bg-amber-500 rounded-full"></div>
                                    </div>
                                </div>
                                <span class="text-[9px] font-semibold text-amber-600 shrink-0">Pending</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50/50">
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">Surabaya Night Run</p>
                                    <div class="mt-1.5 h-1 bg-slate-200 rounded-full overflow-hidden">
                                        <div class="h-full w-full bg-track-500 rounded-full"></div>
                                    </div>
                                </div>
                                <span class="text-[9px] font-semibold text-track-600 shrink-0">Done</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- EO panel --}}
            <div id="panel-eo" class="lane-panel">
                <div class="grid lg:grid-cols-2 gap-10 items-center">
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-4">Kelola, eksekusi, deliver</h3>
                        <p class="text-slate-500 leading-relaxed mb-6">Sebagai EO, Anda menerima event dari Client, mengatur tahapan penyelenggaraan, dan mengelola data peserta hingga race day.</p>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <svg class="w-5 h-5 text-track-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Drag-and-drop tahapan progress event
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <svg class="w-5 h-5 text-track-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Import peserta via CSV & analisis demografi
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-600">
                                <svg class="w-5 h-5 text-track-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Kelola semua event dari berbagai Client
                            </li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-auth-lg p-4">
                        <p class="text-xs font-bold text-slate-800 mb-3">Progress — Jakarta Corporate Run</p>
                        <div class="space-y-2">
                            @foreach([['TOR & Kontrak', true], ['Registrasi Dibuka', true], ['Desain Medali', true], ['Race Pack', false], ['Briefing EO', false]] as [$step, $done])
                            <div class="flex items-center gap-3 p-2.5 rounded-lg {{ $done ? 'bg-primary-50 border border-primary-100' : 'bg-slate-50 border border-slate-100' }}">
                                <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 {{ $done ? 'bg-track-500 text-white' : 'bg-slate-200 text-slate-400' }}">
                                    @if($done)
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @else
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    @endif
                                </span>
                                <span class="text-xs font-medium {{ $done ? 'text-slate-800' : 'text-slate-400' }}">{{ $step }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur — editorial columns --}}
    <section id="fitur" class="py-20 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto">
            <p class="editorial-label text-[11px] font-bold text-accent-500 uppercase mb-3">Fitur</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-12">Yang ada di dalam RunFlow</h2>

            <div class="grid sm:grid-cols-2 gap-x-12 gap-y-10">
                <article class="border-t border-slate-200 pt-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Manajemen Event</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Buat event, upload TOR, definisikan kategori lomba & kuota. Semua informasi event dalam satu halaman terpadu.</p>
                </article>
                <article class="border-t border-slate-200 pt-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Data Peserta</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Import peserta via CSV, lihat demografi gender & usia lewat grafik interaktif, filter per kategori lomba.</p>
                </article>
                <article class="border-t border-slate-200 pt-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Progress Tracking</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pantau 8+ tahapan penyelenggaraan dengan drag-and-drop. Buat template tahapan khusus untuk setiap event.</p>
                </article>
                <article class="border-t border-slate-200 pt-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Komunikasi Langsung</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Pesan built-in antara Client dan EO per event. Tidak perlu pindah ke WhatsApp atau email.</p>
                </article>
                <article class="border-t border-slate-200 pt-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Dashboard Analitik</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Grafik gender dan usia peserta yang interaktif. Semua data registrasi dalam satu tampilan.</p>
                </article>
                <article class="border-t border-slate-200 pt-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">AI Analytics</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Tanya AI tentang performa event — tren pendaftaran, demografi, dan rekomendasi strategi.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto rounded-2xl bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-12 sm:px-12 sm:py-14 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Event berikutnya dimulai dari sini.</h2>
                <p class="text-primary-200 text-sm mt-2 max-w-md">Daftar gratis sebagai Client dan ajukan event lari pertama Anda.</p>
            </div>
            <a href="{{ route('register') }}"
               class="inline-flex justify-center items-center shrink-0 bg-white text-primary-700 hover:bg-primary-50 font-bold text-sm px-8 py-3.5 rounded-xl transition-all shadow-lg shadow-black/10">
                Daftar Sekarang — Gratis
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-10 bg-slate-950 border-t border-slate-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <x-runflow-logo size="sm" variant="light" :href="route('home')" />
            <div class="flex items-center gap-6 text-sm text-slate-500">
                <a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk</a>
                <a href="{{ route('register') }}" class="hover:text-white transition-colors">Daftar</a>
                <span>&copy; {{ date('Y') }} RunFlow</span>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('.lane-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                const lane = tab.dataset.lane;
                document.querySelectorAll('.lane-tab').forEach(t => {
                    const active = t.dataset.lane === lane;
                    t.setAttribute('aria-selected', active);
                    t.classList.toggle('bg-primary-600', active);
                    t.classList.toggle('text-white', active);
                    t.classList.toggle('shadow-sm', active);
                    t.classList.toggle('text-slate-500', !active);
                });
                document.querySelectorAll('.lane-panel').forEach(p => p.classList.remove('active'));
                document.getElementById('panel-' + lane).classList.add('active');
            });
        });
    </script>
</body>
</html>
