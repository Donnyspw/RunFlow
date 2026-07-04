<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RunFlow') — RunFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 900: '#1e3a8a' },
                        accent: { 500: '#f97316', 600: '#ea580c' }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('head')
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

{{-- Navbar --}}
<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-primary-700">RunFlow</span>
                <span class="hidden sm:inline text-xs bg-gray-100 text-gray-500 rounded px-2 py-0.5">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <div class="flex items-center gap-4">
                {{-- Nav links --}}
                <div class="hidden md:flex items-center gap-1">
                    @if(auth()->user()->isClient())
                        @php
                            $unreadCount = \App\Models\Message::whereHas('event', fn($q) => $q->where('id_client', auth()->id()))
                                ->where('id_pengirim', '!=', auth()->id())
                                ->whereNull('read_at')
                                ->count();
                        @endphp
                        <a href="{{ route('client.dashboard') }}" class="nav-link @yield('nav_dashboard')">Dashboard</a>
                        <a href="{{ route('client.events.index') }}" class="nav-link @yield('nav_events')">Event Saya</a>
                        <a href="{{ route('client.messages.index') }}" class="nav-link @yield('nav_messages') relative inline-flex items-center gap-1.5">
                            Pesan
                            @if($unreadCount > 0)
                                <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] font-bold rounded-full leading-none">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif
                        </a>
                    @else
                        @php
                            $eoUnreadCount = \App\Models\Message::where('id_pengirim', '!=', auth()->id())
                                ->whereNull('read_at')
                                ->count();
                        @endphp
                        <a href="{{ route('eo.dashboard') }}" class="nav-link @yield('nav_dashboard')">Dashboard</a>
                        <a href="{{ route('eo.manage-events') }}" class="nav-link @yield('nav_events')">Kelola Event</a>
                        <a href="{{ route('eo.data-peserta') }}" class="nav-link @yield('nav_peserta')">Data Peserta</a>
                        <a href="{{ route('eo.messages.index') }}" class="nav-link @yield('nav_messages') relative inline-flex items-center gap-1.5">
                            Pesan
                            @if($eoUnreadCount > 0)
                                <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] font-bold rounded-full leading-none">
                                    {{ $eoUnreadCount > 99 ? '99+' : $eoUnreadCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('eo.users.index') }}" class="nav-link @yield('nav_users')">Pengguna</a>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600 hidden sm:block">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
    .nav-link { @apply text-sm text-gray-600 hover:text-primary-600 px-3 py-1.5 rounded-lg hover:bg-primary-50 transition font-medium; }
    .nav-link.active { @apply text-primary-700 bg-primary-50; }
    .badge-pending { @apply bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full; }
    .badge-progress { @apply bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full; }
    .badge-done { @apply bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full; }
    .badge-cancelled { @apply bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full; }
    .btn-primary { @apply bg-primary-600 hover:bg-primary-700 text-white font-medium px-4 py-2 rounded-lg transition text-sm; }
    .btn-secondary { @apply bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-medium px-4 py-2 rounded-lg transition text-sm; }
    .btn-danger { @apply bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-2 rounded-lg transition text-sm; }
    .card { @apply bg-white rounded-xl shadow-sm border border-gray-100 p-6; }
    .form-input { @apply w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500; }
    .form-label { @apply block text-sm font-medium text-gray-700 mb-1; }
</style>

{{-- Main content --}}
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm flex items-center gap-2">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    @if(session('import_errors') && count(session('import_errors')) > 0)
        <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
            <p class="font-medium mb-2">Beberapa baris CSV dilewati:</p>
            <ul class="list-disc list-inside space-y-1 max-h-40 overflow-y-auto">
                @foreach(session('import_errors') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

@stack('scripts')
</body>
</html>
