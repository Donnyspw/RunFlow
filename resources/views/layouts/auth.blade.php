<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') — RunFlow</title>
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
                        primary: { 50:'#eef4ff',100:'#dbeafe',200:'#bfdbfe',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#172554',950:'#0f172a' },
                        accent: { 50:'#fff7ed',100:'#ffedd5',400:'#fb923c',500:'#f97316',600:'#ea580c' },
                        track: { 400:'#34d399',500:'#10b981',600:'#059669' }
                    },
                    boxShadow: {
                        'auth': '0 0 0 1px rgba(15,23,42,.04), 0 2px 4px rgba(15,23,42,.04), 0 12px 40px rgba(15,23,42,.08)',
                        'auth-lg': '0 0 0 1px rgba(15,23,42,.05), 0 4px 8px rgba(15,23,42,.04), 0 24px 64px rgba(15,23,42,.10)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }

        .auth-dot-grid {
            background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .auth-grid {
            background-image:
                linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
            background-size: 56px 56px;
        }

        .auth-noise {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E");
        }

        @keyframes dash-flow { to { stroke-dashoffset: -48; } }
        .track-dash { stroke-dasharray: 6 14; animation: dash-flow 2s linear infinite; }

        @keyframes float-y {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(-1deg); }
        }
        .float-slow { animation: float-y 6s ease-in-out infinite; }

        @keyframes pulse-ring {
            0%, 100% { opacity: .4; transform: scale(1); }
            50% { opacity: .7; transform: scale(1.05); }
        }
        .pulse-ring { animation: pulse-ring 3s ease-in-out infinite; }

        @keyframes fade-up {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fade-up .6s ease-out both; }
        .fade-up-1 { animation-delay: .05s; }
        .fade-up-2 { animation-delay: .12s; }
        .fade-up-3 { animation-delay: .2s; }
        .fade-up-4 { animation-delay: .28s; }

        .auth-input:focus-within {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(59,130,246,.12);
        }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

<div class="min-h-screen flex">
    {{-- Brand panel --}}
    <aside class="hidden lg:flex lg:w-[46%] xl:w-[44%] relative overflow-hidden flex-col justify-between p-10 xl:p-14 text-white"
           style="background: linear-gradient(145deg, #0f172a 0%, #1e3a8a 45%, #1d4ed8 75%, #312e81 100%);">

        <div class="absolute inset-0 auth-grid pointer-events-none"></div>
        <div class="absolute inset-0 auth-noise pointer-events-none"></div>

        <div class="absolute -top-32 -right-32 w-[28rem] h-[28rem] bg-accent-500/25 rounded-full blur-[80px]"></div>
        <div class="absolute bottom-20 -left-20 w-72 h-72 bg-track-500/20 rounded-full blur-[60px]"></div>
        <div class="absolute top-1/2 right-0 w-64 h-64 bg-primary-400/10 rounded-full blur-3xl translate-x-1/2"></div>

        {{-- Track lanes --}}
        <svg class="absolute inset-0 w-full h-full opacity-[0.08] pointer-events-none" preserveAspectRatio="none" viewBox="0 0 500 900" fill="none">
            <path class="track-dash" d="M-30 140 C120 90 200 170 280 130 S460 180 530 150" stroke="white" stroke-width="2.5"/>
            <path class="track-dash" style="animation-delay:-0.6s" d="M-30 340 C140 290 240 380 320 340 S480 390 530 360" stroke="white" stroke-width="2.5"/>
            <path class="track-dash" style="animation-delay:-1.2s" d="M-30 540 C100 500 200 580 300 540 S460 590 530 560" stroke="white" stroke-width="2.5"/>
            <rect x="400" y="125" width="36" height="8" rx="2" fill="white" opacity="0.6" transform="rotate(-8 418 129)"/>
            <rect x="360" y="525" width="36" height="8" rx="2" fill="white" opacity="0.4" transform="rotate(-5 378 529)"/>
        </svg>

        <div class="relative z-10 fade-up">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                <div class="w-11 h-11 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl flex items-center justify-center group-hover:bg-white/15 group-hover:border-white/30 transition-all duration-300 shadow-lg shadow-black/10">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-2xl tracking-tight block leading-none">RunFlow</span>
                    <span class="text-[11px] text-white/50 font-medium tracking-wide uppercase mt-0.5 block">Event Management</span>
                </div>
            </a>
        </div>

        <div class="relative z-10 space-y-10 fade-up fade-up-1">
            <div>
                <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/15 text-white/90 text-xs font-semibold px-3.5 py-1.5 rounded-full mb-5">
                    <span class="w-1.5 h-1.5 bg-track-400 rounded-full pulse-ring"></span>
                    Platform Manajemen Event Lari
                </span>
                <h1 class="text-[2rem] xl:text-[2.35rem] font-extrabold leading-[1.15] tracking-tight">
                    @yield('hero_title')
                </h1>
                <p class="mt-4 text-white/65 text-[15px] leading-relaxed max-w-md">
                    @yield('hero_subtitle')
                </p>
            </div>

            {{-- Mini dashboard preview --}}
            <div class="relative max-w-sm">
                <div class="absolute -inset-3 bg-white/5 rounded-3xl blur-xl"></div>
                <div class="relative bg-white/[0.07] backdrop-blur-md border border-white/15 rounded-2xl p-5 shadow-2xl shadow-black/20">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-semibold text-white/50 uppercase tracking-wider">Dashboard Preview</p>
                        <span class="text-[10px] bg-track-500/20 text-track-400 border border-track-500/30 px-2 py-0.5 rounded-full font-semibold">Live</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2.5 mb-4">
                        <div class="bg-white/10 rounded-xl p-3 border border-white/10">
                            <p class="text-lg font-extrabold leading-none">12</p>
                            <p class="text-[10px] text-white/45 mt-1">Event aktif</p>
                        </div>
                        <div class="bg-white/10 rounded-xl p-3 border border-white/10">
                            <p class="text-lg font-extrabold text-accent-400 leading-none">3.2K</p>
                            <p class="text-[10px] text-white/45 mt-1">Peserta</p>
                        </div>
                        <div class="bg-white/10 rounded-xl p-3 border border-white/10">
                            <p class="text-lg font-extrabold text-track-400 leading-none">87%</p>
                            <p class="text-[10px] text-white/45 mt-1">Progress</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center gap-3 bg-white/5 rounded-lg px-3 py-2 border border-white/8">
                            <div class="w-2 h-2 rounded-full bg-track-400 shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold truncate">Jakarta Marathon 2026</p>
                                <div class="mt-1.5 h-1 bg-white/10 rounded-full overflow-hidden"><div class="h-full w-4/5 bg-gradient-to-r from-primary-400 to-track-400 rounded-full"></div></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-white/5 rounded-lg px-3 py-2 border border-white/8">
                            <div class="w-2 h-2 rounded-full bg-accent-400 shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold truncate">Bandung Trail Run</p>
                                <div class="mt-1.5 h-1 bg-white/10 rounded-full overflow-hidden"><div class="h-full w-1/2 bg-gradient-to-r from-accent-400 to-accent-500 rounded-full"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10 grid grid-cols-3 gap-4 pt-8 border-t border-white/10 fade-up fade-up-2">
            <div class="text-center lg:text-left">
                <p class="text-2xl font-extrabold tracking-tight">100+</p>
                <p class="text-white/45 text-xs mt-0.5 font-medium">Event berhasil</p>
            </div>
            <div class="text-center lg:text-left">
                <p class="text-2xl font-extrabold text-accent-400 tracking-tight">50K+</p>
                <p class="text-white/45 text-xs mt-0.5 font-medium">Peserta</p>
            </div>
            <div class="text-center lg:text-left">
                <p class="text-2xl font-extrabold text-track-400 tracking-tight">98%</p>
                <p class="text-white/45 text-xs mt-0.5 font-medium">Kepuasan</p>
            </div>
        </div>

        {{-- Runner --}}
        <svg class="absolute bottom-24 right-8 w-28 h-28 text-white/[0.06] float-slow pointer-events-none" viewBox="0 0 80 80" fill="currentColor">
            <circle cx="58" cy="14" r="7"/>
            <path d="M50 22 L42 36 L34 32 L24 52 L30 56 L38 42 L46 46 L56 68 L66 64 L52 38 L58 26 Z"/>
        </svg>
    </aside>

    {{-- Form panel --}}
    <main class="flex-1 flex flex-col min-h-screen relative">
        <div class="absolute inset-0 auth-dot-grid opacity-40 pointer-events-none"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-bl from-primary-100/60 via-transparent to-transparent pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-accent-50/80 via-transparent to-transparent pointer-events-none"></div>

        {{-- Mobile header --}}
        <div class="lg:hidden relative z-10 px-6 py-4 border-b border-slate-200/80 bg-white/80 backdrop-blur-md">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                <div class="w-9 h-9 bg-gradient-to-br from-primary-600 to-primary-800 rounded-xl flex items-center justify-center shadow-md shadow-primary-600/20">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="font-extrabold text-lg text-slate-900">RunFlow</span>
            </a>
        </div>

        <div class="flex-1 flex items-center justify-center p-6 sm:p-10 lg:p-12 relative z-10">
            <div class="w-full @yield('form_width', 'max-w-[420px]') fade-up fade-up-2">
                <div class="bg-white rounded-2xl shadow-auth-lg border border-slate-200/80 p-7 sm:p-8 @yield('card_extra', '')">
                    @yield('content')
                </div>

                <p class="mt-6 text-center text-xs text-slate-400">
                    &copy; {{ date('Y') }} RunFlow · Platform Manajemen Event Lari Indonesia
                </p>
            </div>
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
