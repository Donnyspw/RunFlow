@extends('layouts.app')
@section('title', $event->nama_event)
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('client.dashboard') }}" class="w-9 h-9 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 hover:text-gray-600 hover:border-gray-300 transition-all shadow-sm flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-gray-900 truncate">{{ $event->nama_event }}</h1>
                <p class="text-gray-400 text-sm mt-0.5 flex items-center gap-2 flex-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    {{ $event->kategori_event }}
                    <span class="text-gray-300">·</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $event->tanggal_event->format('d M Y') }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" data-drawer-open="drawer-chat-eo"
                class="relative inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all shadow-sm hover:shadow">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                Chat EO
                @if($firstUnreadId)
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 border-2 border-white rounded-full"></span>
                @endif
            </button>
            <button type="button" data-drawer-open="drawer-chat-ai"
                class="inline-flex items-center gap-2 bg-white hover:bg-purple-50 text-purple-700 border border-purple-200 text-sm font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                AI Insight
            </button>
            @include('components.status-badge', ['status' => $event->status_event])
            @if($isIncompleteData)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Incomplete Data</span>
            @endif
        </div>
    </div>

    @if($event->isRejected() && $event->alasan_penolakan)
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <p class="font-semibold">Pengajuan ditolak oleh EO</p>
        <p class="mt-1">{{ $event->alasan_penolakan }}</p>
        @if($event->ditinjau_pada)
            <p class="text-xs text-red-600 mt-2">Ditolak pada {{ $event->ditinjau_pada->format('d M Y H:i') }}</p>
        @endif
    </div>
    @endif

    @if($event->isPending())
    <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
        Data analitik akan tersedia setelah event disetujui EO dan data peserta diimpor.
    </div>
    @endif

    {{-- KPI row --}}
    @php
        $totalKuota = $kategoriStats->sum('kuota');
        $capaiTarget = $event->target_peserta > 0
            ? min(100, round(($stats['jumlah_peserta'] / $event->target_peserta) * 100, 1))
            : 0;
        $progressPercent = $event->progress->count() > 0
            ? round($event->progress->where('status_tahapan', 'Done')->count() / $event->progress->count() * 100)
            : 0;
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="stat-card text-center">
            <div class="text-3xl font-extrabold text-gray-900">{{ $stats['jumlah_peserta'] }}</div>
            <div class="text-xs text-gray-400 mt-1">dari target <span class="font-semibold text-gray-600">{{ number_format($event->target_peserta) }}</span></div>
            <div class="text-xs text-gray-500 font-medium mt-1">Peserta Terdaftar</div>
        </div>
        <div class="stat-card text-center">
            <div class="text-3xl font-extrabold {{ $capaiTarget >= 80 ? 'text-green-500' : ($capaiTarget >= 40 ? 'text-blue-500' : 'text-amber-500') }}">{{ $capaiTarget }}%</div>
            <div class="w-full bg-gray-100 rounded-full h-1.5 mt-2">
                <div class="h-1.5 rounded-full {{ $capaiTarget >= 80 ? 'bg-green-500' : ($capaiTarget >= 40 ? 'bg-blue-500' : 'bg-amber-400') }}" style="width: {{ $capaiTarget }}%"></div>
            </div>
            <div class="text-xs text-gray-500 font-medium mt-1.5">Pencapaian Target</div>
        </div>
        <div class="stat-card text-center">
            <div class="text-3xl font-extrabold text-purple-500">{{ $event->kategoriLomba->count() }}</div>
            <div class="text-xs text-gray-500 font-medium mt-1">Kategori Lomba</div>
        </div>
        <div class="stat-card text-center">
            <div class="text-3xl font-extrabold {{ $progressPercent >= 80 ? 'text-green-500' : 'text-primary-500' }}">{{ $progressPercent }}%</div>
            <div class="w-full bg-gray-100 rounded-full h-1.5 mt-2">
                <div class="h-1.5 rounded-full bg-primary-500" style="width: {{ $progressPercent }}%"></div>
            </div>
            <div class="text-xs text-gray-500 font-medium mt-1.5">Tahapan Selesai</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            {{-- Kategori Lomba + kuota --}}
            <div class="card">
                <h2 class="text-lg font-bold text-gray-900 mb-5">Kategori Lomba & Kuota</h2>
                @if($kategoriStats->isEmpty())
                    <div class="text-center py-8">
                        <p class="text-gray-400 text-sm">Belum ada kategori lomba didefinisikan.</p>
                    </div>
                @else
                    <div class="space-y-4 mb-6">
                        @foreach($kategoriStats as $kat)
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-semibold text-gray-800">{{ $kat['nama'] }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="text-gray-500">{{ $kat['terdaftar'] }}/{{ $kat['kuota'] }}</span>
                                    <span class="text-xs font-bold {{ $kat['persen'] >= 90 ? 'text-red-600' : ($kat['persen'] >= 70 ? 'text-amber-600' : 'text-green-600') }}">{{ $kat['persen'] }}%</span>
                                </div>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full transition-all {{ $kat['persen'] >= 90 ? 'bg-red-500' : ($kat['persen'] >= 70 ? 'bg-amber-400' : 'bg-primary-500') }}"
                                    style="width: {{ $kat['persen'] }}%"></div>
                            </div>
                            @if($kat['persen'] >= 90)
                                <p class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    Kuota hampir penuh — sisa {{ $kat['sisa'] }} slot
                                </p>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    @if($analyticsReady)
                    <div class="h-64 mt-4">
                        <canvas id="chartKategoriLomba"></canvas>
                    </div>
                    @endif
                @endif
            </div>

            {{-- Statistik Revenue --}}
            @if($analyticsReady)
            <div class="card">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-9 h-9 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Statistik Revenue</h2>
                        <p class="text-xs text-gray-400">Pendapatan dari {{ $stats['jumlah_peserta'] }} peserta terdaftar</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-emerald-50 rounded-xl p-4 text-center border border-emerald-100">
                        <div class="text-2xl font-extrabold text-emerald-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        <div class="text-xs text-emerald-700 font-medium mt-1">Total Revenue</div>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 text-center border border-gray-100">
                        <div class="text-2xl font-extrabold text-gray-800">Rp {{ number_format($rataRataBayar, 0, ',', '.') }}</div>
                        <div class="text-xs text-gray-500 font-medium mt-1">Rata-rata per Peserta</div>
                    </div>
                </div>

                @if($revenueStats->isNotEmpty())
                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-xs text-gray-400 border-b border-gray-100">
                                <th class="pb-3 font-medium">Kategori</th>
                                <th class="pb-3 font-medium text-center">Peserta</th>
                                <th class="pb-3 font-medium text-right">Rata-rata</th>
                                <th class="pb-3 font-medium text-right">Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($revenueStats as $rev)
                            <tr>
                                <td class="py-3 font-semibold text-gray-800">{{ $rev['nama'] }}</td>
                                <td class="py-3 text-center text-gray-600">{{ $rev['terdaftar'] }}</td>
                                <td class="py-3 text-right text-gray-500">Rp {{ number_format($rev['rata_harga'], 0, ',', '.') }}</td>
                                <td class="py-3 text-right font-bold text-emerald-600">Rp {{ number_format($rev['revenue'], 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                            <tr class="border-t border-gray-200">
                                <td class="pt-3 font-bold text-gray-900" colspan="3">Total</td>
                                <td class="pt-3 text-right font-extrabold text-emerald-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if($totalRevenue > 0)
                <div class="h-52">
                    <canvas id="chartRevenue"></canvas>
                </div>
                @endif
                @endif
            </div>
            @endif

            {{-- ============================================================ --}}
            {{-- DEMOGRAFI PESERTA — Grafik Interaktif (FR-003)               --}}
            {{-- ============================================================ --}}
            @if($analyticsReady)
            <div class="card">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-9 h-9 bg-indigo-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Demografi Peserta</h2>
                        <p class="text-xs text-gray-400">Total {{ $stats['jumlah_peserta'] }} peserta terdaftar · Data real-time</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    {{-- Donut Chart — Distribusi Gender --}}
                    <div class="flex flex-col items-center">
                        <p class="text-sm font-semibold text-gray-700 mb-4 self-start flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Distribusi Gender
                        </p>
                        <div class="relative w-full max-w-xs h-52">
                            <canvas id="chartGender"></canvas>
                        </div>
                        <div class="flex justify-center gap-5 mt-4">
                            @php
                                $genderTotal = is_array($stats['gender'])
                                    ? array_sum($stats['gender'])
                                    : collect($stats['gender'])->sum();
                            @endphp
                            @foreach($stats['gender'] as $gender => $count)
                            @php
                                $pct = $genderTotal > 0 ? round($count / $genderTotal * 100) : 0;
                            @endphp
                            <div class="text-center">
                                <div class="flex items-center gap-1.5 justify-center mb-1">
                                    <span class="w-3 h-3 rounded-full {{ $gender === 'L' ? 'bg-blue-500' : 'bg-pink-400' }}"></span>
                                    <span class="text-xs text-gray-500 font-medium">{{ $gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </div>
                                <span class="text-lg font-extrabold text-gray-800">{{ $count }}</span>
                                <span class="block text-xs text-gray-400">{{ $pct }}%</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Bar Chart — Sebaran Usia --}}
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Sebaran Kelompok Usia
                        </p>
                        <div class="relative h-52">
                            <canvas id="chartUsia"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Progress EO --}}
            <div class="card">
                <h2 class="text-lg font-bold text-gray-900 mb-5">Progress Penyelenggaraan</h2>
                @if($event->progress->isEmpty())
                    <div class="text-center py-8">
                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <p class="text-gray-400 text-sm">Belum ada progress dari EO.</p>
                    </div>
                @else
                    <div class="space-y-2">
                        @foreach($event->progress->sortBy('urutan') as $prog)
                        <div class="flex items-start gap-3 p-3.5 bg-gray-50 rounded-xl border border-gray-100">
                            @php
                                $dotColor = match($prog->status_tahapan) {
                                    'Done' => 'bg-green-500',
                                    'In Progress', 'On Progress' => 'bg-blue-500',
                                    default => 'bg-gray-300'
                                };
                            @endphp
                            <div class="w-5 h-5 rounded-full {{ $dotColor }} flex-shrink-0 mt-0.5 shadow-sm"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <p class="text-sm font-semibold text-gray-800">{{ $prog->nama_tahapan }}</p>
                                    @include('components.status-badge', ['status' => $prog->status_tahapan])
                                </div>
                                @if($prog->catatan)
                                    <p class="text-xs text-gray-500 mt-1">{{ $prog->catatan }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Review EO (FR-007) --}}
            @if($event->isCompleted())
            <div class="card">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Review & Evaluasi EO</h2>
                @if($event->review)
                    <div class="bg-amber-50 border border-amber-100 rounded-xl p-4">
                        <div class="flex items-center gap-1 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $event->review->rating ? 'text-amber-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="ml-2 text-sm font-bold text-gray-800">{{ $event->review->rating }}/5</span>
                        </div>
                        @if($event->review->komentar)
                            <p class="text-sm text-gray-700">{{ $event->review->komentar }}</p>
                        @endif
                    </div>
                @else
                    <form method="POST" action="{{ route('client.events.review.store', $event) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="form-label">Rating <span class="text-red-500">*</span></label>
                            <div class="flex gap-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" @checked(old('rating') == $i) required>
                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-gray-200 text-sm font-bold text-gray-500 peer-checked:bg-amber-400 peer-checked:text-white peer-checked:border-amber-400 hover:border-amber-300 transition">{{ $i }}</span>
                                    </label>
                                @endfor
                            </div>
                            @error('rating')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="form-label">Komentar (opsional)</label>
                            <textarea name="komentar" rows="3" maxlength="1000" class="form-input" placeholder="Bagaimana performa EO dalam mengelola event ini?">{{ old('komentar') }}</textarea>
                        </div>
                        <button type="submit" class="btn-primary text-sm">Kirim Review</button>
                    </form>
                @endif
            </div>
            @endif

        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">

            {{-- Info Event --}}
            <div class="card">
                <h3 class="font-bold text-gray-900 mb-4">Info Event</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <div>
                            <p class="text-gray-400 text-xs">Jenis Event</p>
                            <p class="font-semibold text-gray-800">{{ $event->kategori_event }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <div>
                            <p class="text-gray-400 text-xs">Tanggal</p>
                            <p class="font-semibold text-gray-800">{{ $event->tanggal_event->format('l, d F Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-gray-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <div>
                            <p class="text-gray-400 text-xs">Target Peserta</p>
                            <p class="font-semibold text-gray-800">{{ number_format($event->target_peserta) }} orang</p>
                        </div>
                    </div>
                    @if($event->file_tor)
                    <div class="pt-2 border-t border-gray-100">
                        <a href="{{ route('events.tor.download', $event) }}" target="_blank"
                           class="flex items-center gap-2 text-primary-600 hover:text-primary-700 text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Download File TOR
                        </a>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- Drawer: Chat EO --}}
    <x-drawer id="drawer-chat-eo" title="Percakapan dengan EO" :subtitle="$event->messages->count() . ' pesan'" accent="primary">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
        </x-slot:icon>
        @include('client.events.partials.chat-eo-panel')
    </x-drawer>

    {{-- Drawer: AI Insight (Client only) --}}
    <x-drawer id="drawer-chat-ai" title="AI Analytics" subtitle="Analisis event dengan Gemini AI" accent="purple">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
        </x-slot:icon>
        @include('client.events.partials.chat-ai-panel')
    </x-drawer>
</div>

{{-- marked.js + AI markdown style — selalu dimuat --}}
@push('head')
<script src="https://cdn.jsdelivr.net/npm/marked@9.1.6/marked.min.js"></script>
<style>
    .ai-markdown              { overflow-wrap: break-word; }
    .ai-markdown p            { margin-bottom: 0.6rem; line-height: 1.75; }
    .ai-markdown p:last-child { margin-bottom: 0; }
    .ai-markdown strong       { font-weight: 700; color: #581c87; }
    .ai-markdown em           { font-style: italic; color: #6b21a8; }
    .ai-markdown ul           { list-style: none; margin: 0.5rem 0 0.75rem; padding: 0; }
    .ai-markdown ul li        { position: relative; padding-left: 1rem; margin-bottom: 0.4rem; }
    .ai-markdown ul li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0.45rem;
        width: 6px; height: 6px;
        background: #c084fc; border-radius: 50%;
    }
    .ai-markdown ol           { list-style: none; margin: 0.5rem 0 0.75rem; padding: 0; counter-reset: ai-list; }
    .ai-markdown ol li        { position: relative; padding-left: 1.4rem; margin-bottom: 0.4rem; counter-increment: ai-list; }
    .ai-markdown ol li::before {
        content: counter(ai-list) '.';
        position: absolute;
        left: 0;
        top: 0.05rem;
        font-weight: 700; color: #9333ea; font-size: 0.75rem;
    }
    .ai-markdown h1, .ai-markdown h2, .ai-markdown h3 {
        font-weight: 700; color: #581c87; margin: 0.8rem 0 0.4rem;
    }
    .ai-markdown h1 { font-size: 1rem; }
    .ai-markdown h2 { font-size: 0.9rem; }
    .ai-markdown h3 { font-size: 0.85rem; }
    .ai-markdown hr { border: none; border-top: 1px dashed #e9d5ff; margin: 0.75rem 0; }
    .ai-markdown code {
        background: #f3e8ff; color: #7e22ce;
        padding: 0.1rem 0.35rem; border-radius: 4px;
        font-size: 0.8rem; font-family: monospace;
        overflow-wrap: break-word;
    }
    .ai-markdown a { color: #9333ea; text-decoration: underline; overflow-wrap: break-word; }
</style>
@endpush

@push('scripts')
<script>
// ── Drawer open/close ───────────────────────────────────────────────────
(function () {
    function openDrawer(id) {
        const root = document.getElementById(id);
        if (!root) return;
        document.querySelectorAll('.drawer-root:not(.hidden)').forEach(el => {
            if (el.id !== id) closeDrawer(el.id, false);
        });
        root.classList.remove('hidden');
        requestAnimationFrame(() => {
            root.querySelector('.drawer-panel')?.classList.remove('translate-x-full');
        });
        document.body.style.overflow = 'hidden';
        if (id === 'drawer-chat-eo') {
            setTimeout(() => document.getElementById('msg-input')?.focus(), 250);
        }
        if (id === 'drawer-chat-ai') {
            setTimeout(() => document.getElementById('ai-textarea')?.focus(), 250);
        }
    }

    function closeDrawer(id, restoreScroll = true) {
        const root = document.getElementById(id);
        if (!root) return;
        root.querySelector('.drawer-panel')?.classList.add('translate-x-full');
        setTimeout(() => {
            root.classList.add('hidden');
            if (restoreScroll && !document.querySelector('.drawer-root:not(.hidden)')) {
                document.body.style.overflow = '';
            }
        }, 200);
    }

    window.openDrawer = openDrawer;
    window.closeDrawer = closeDrawer;

    document.addEventListener('click', function (e) {
        const openBtn = e.target.closest('[data-drawer-open]');
        if (openBtn) {
            e.preventDefault();
            openDrawer(openBtn.dataset.drawerOpen);
            return;
        }
        const closeBtn = e.target.closest('[data-drawer-close]');
        if (closeBtn) {
            e.preventDefault();
            closeDrawer(closeBtn.dataset.drawerClose);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('.drawer-root:not(.hidden)').forEach(el => closeDrawer(el.id));
    });

    @if($firstUnreadId || request('open') === 'chat')
    document.addEventListener('DOMContentLoaded', function () {
        openDrawer('drawer-chat-eo');
    });
    @endif
})();

// ── Render markdown AI + AJAX submit ────────────────────────────────────
(function () {
    function renderMarkdown(el) {
        if (typeof marked !== 'undefined') {
            el.innerHTML = marked.parse(el.getAttribute('data-raw') || '');
        }
    }

    // Render semua bubble AI yang sudah ada saat load
    if (typeof marked !== 'undefined') {
        marked.setOptions({ breaks: true, gfm: true });
        document.querySelectorAll('.ai-response-content').forEach(renderMarkdown);
    }

    const aiBody   = document.getElementById('ai-chat-body');
    if (aiBody) aiBody.scrollTop = aiBody.scrollHeight;

    // ── AJAX submit ───────────────────────────────────────────────────────
    const form      = document.getElementById('ai-chat-form');
    const ta        = document.getElementById('ai-textarea');
    const submitBtn = document.getElementById('ai-submit-btn');
    const sendIcon  = document.getElementById('ai-send-icon');
    const loadIcon  = document.getElementById('ai-loading-icon');

    if (!form || !ta) return;

    function setLoading(on) {
        ta.disabled         = on;
        submitBtn.disabled  = on;
        sendIcon.classList.toggle('hidden', on);
        loadIcon.classList.toggle('hidden', !on);
    }

    function buildUserBubble(text, initial, time) {
        const wrap = document.createElement('div');
        wrap.className = 'flex items-end gap-2 flex-row-reverse';
        wrap.innerHTML = `
            <div class="w-8 h-8 bg-primary-600 rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs font-bold shadow-sm">
                ${initial}
            </div>
            <div class="max-w-[72%] space-y-1">
                <p class="text-xs text-gray-400 text-right px-1">Saya · ${time}</p>
                <div class="bg-primary-600 text-white px-4 py-3 rounded-2xl rounded-br-sm text-sm leading-relaxed shadow-sm break-words">
                    ${text.replace(/</g,'&lt;').replace(/>/g,'&gt;')}
                </div>
            </div>`;
        return wrap;
    }

    function buildAIBubble(rawJawaban, time) {
        const wrap = document.createElement('div');
        wrap.className = 'flex items-end gap-2';
        wrap.innerHTML = `
            <div class="w-8 h-8 bg-white border border-purple-200 rounded-full flex-shrink-0 flex items-center justify-center shadow-sm">
                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0 space-y-1">
                <p class="text-xs text-gray-400 px-1">Gemini AI · ${time}</p>
                <div class="bg-white border border-gray-200 px-5 py-4 rounded-2xl rounded-bl-sm shadow-sm min-w-0">
                    <div class="ai-response-content ai-markdown text-sm text-gray-700 leading-relaxed"
                         data-raw=""></div>
                </div>
            </div>`;
        const responseEl = wrap.querySelector('.ai-response-content');
        responseEl.setAttribute('data-raw', rawJawaban);
        renderMarkdown(responseEl);
        return wrap;
    }

    function removeEmptyState() {
        const empty = aiBody?.querySelector('.flex.flex-col.h-full');
        if (empty) empty.remove();
    }

    async function submitAI(e) {
        e.preventDefault();
        const text = ta.value.trim();
        if (!text) return;

        setLoading(true);
        removeEmptyState();

        // Tambahkan bubble user segera
        if (aiBody) {
            const now = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            aiBody.appendChild(buildUserBubble(text, form.dataset.initial || '?', now));
            aiBody.scrollTop = aiBody.scrollHeight;
        }

        try {
            const res = await fetch(form.dataset.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.dataset.csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ pertanyaan: text }),
            });

            if (!res.ok) throw new Error('Server error ' + res.status);
            const data = await res.json();

            if (aiBody) {
                aiBody.appendChild(buildAIBubble(data.jawaban, data.time));
                aiBody.scrollTop = aiBody.scrollHeight;
            }

            // Reset textarea
            ta.value = '';
            ta.style.height = 'auto';
            document.getElementById('char-count').textContent = '0';
        } catch (err) {
            alert('Gagal menghubungi AI. Coba lagi.');
        } finally {
            setLoading(false);
            ta.focus();
        }
    }

    form.addEventListener('submit', submitAI);

    // Enter = kirim, Shift+Enter = newline
    ta.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
        }
    });

    // Simpan initial user dari server ke form dataset
    form.dataset.initial = '{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}';
})();

function fillPrompt(text) {
    const ta = document.getElementById('ai-textarea');
    if (!ta) return;
    ta.value = text;
    document.getElementById('char-count').textContent = text.length;
    openDrawer('drawer-chat-ai');
    ta.focus();
}

// ── AJAX Chat Real-time ─────────────────────────────────────────────────
(function () {
    const msgBody  = document.getElementById('msg-chat-body');
    const msgForm  = document.getElementById('msg-form');
    const msgInput = document.getElementById('msg-input');
    const msgBtn   = document.getElementById('msg-btn');
    const msgFile  = document.getElementById('msg-file');
    const fileBtn  = document.getElementById('msg-file-btn');
    const filePreview = document.getElementById('msg-file-preview');
    const fileName = document.getElementById('msg-file-name');
    const fileRemove = document.getElementById('msg-file-remove');
    const errorText = document.getElementById('msg-error');

    if (!msgBody || !msgForm) return;

    const fetchUrl = '{{ route("client.messages.fetch", $event) }}';
    const storeUrl = '{{ route("client.messages.store", $event) }}';
    const destroyUrlTemplate = '{{ route("client.messages.destroy", ["event" => $event, "message" => "__ID__"]) }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                   || '{{ csrf_token() }}';

    let lastId = {{ $event->messages->last()?->id ?? 0 }};
    let since = new Date().toISOString();

    function isAtBottom() {
        return msgBody.scrollHeight - msgBody.scrollTop - msgBody.clientHeight < 60;
    }

    function scrollToBottom() {
        msgBody.scrollTop = msgBody.scrollHeight;
    }

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value ?? '';
        return element.innerHTML;
    }

    function formatBytes(bytes) {
        if (!bytes) return '0 KB';
        return bytes < 1048576
            ? `${(bytes / 1024).toFixed(1)} KB`
            : `${(bytes / 1048576).toFixed(1)} MB`;
    }

    function attachmentMarkup(msg) {
        if (!msg.attachment_url) return '';

        const url = escapeHtml(msg.attachment_url);
        const name = escapeHtml(msg.attachment_name || 'Lampiran');
        const margin = msg.isi_pesan ? 'mb-2' : '';

        if (msg.attachment_is_image) {
            return `<a href="${url}" target="_blank" rel="noopener" class="block ${margin}">
                <img src="${url}" alt="${name}" class="max-w-full max-h-64 rounded-xl object-contain bg-black/5">
            </a>`;
        }

        const fileBackground = msg.is_me ? 'bg-white/15' : 'bg-gray-100';
        return `<a href="${url}" class="block ${margin}">
            <span class="flex items-center gap-2 rounded-xl px-3 py-2 ${fileBackground}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.2 7.8l-6.4 6.4a2 2 0 102.8 2.8l7.1-7.1a4 4 0 10-5.7-5.7L5.9 11.3a6 6 0 108.5 8.5l5.7-5.7"/>
                </svg>
                <span class="min-w-0">
                    <span class="block truncate font-semibold">${name}</span>
                    <span class="block text-xs opacity-75">${formatBytes(msg.attachment_size)}</span>
                </span>
            </span>
        </a>`;
    }

    function bubbleClasses(msg) {
        if (msg.is_deleted) {
            return msg.is_me
                ? 'msg-bubble px-4 py-3 text-sm leading-relaxed shadow-sm break-words bg-primary-600/70 text-white/80 italic rounded-2xl rounded-br-sm'
                : 'msg-bubble px-4 py-3 text-sm leading-relaxed shadow-sm break-words bg-white text-gray-400 italic rounded-2xl rounded-bl-sm border border-gray-200';
        }

        return msg.is_me
            ? 'msg-bubble px-4 py-3 text-sm leading-relaxed shadow-sm break-words bg-primary-600 text-white rounded-2xl rounded-br-sm'
            : 'msg-bubble px-4 py-3 text-sm leading-relaxed shadow-sm break-words bg-white text-gray-800 rounded-2xl rounded-bl-sm border border-gray-200';
    }

    function bubbleBody(msg) {
        if (msg.is_deleted) {
            return '<div>Pesan dihapus</div>';
        }

        const messageText = msg.isi_pesan
            ? `<div>${escapeHtml(msg.isi_pesan)}</div>`
            : '';

        return `${attachmentMarkup(msg)}${messageText}`;
    }

    function deleteButton(msg) {
        if (!msg.is_me || msg.is_deleted) return '';
        return `<button type="button" class="msg-delete-btn text-[11px] text-gray-400 hover:text-red-500 px-1 transition-colors" data-msg-id="${msg.id}">Hapus</button>`;
    }

    function buildBubble(msg) {
        const wrapper = document.createElement('div');
        wrapper.className = 'flex items-end gap-2 ' + (msg.is_me ? 'flex-row-reverse' : '');
        wrapper.dataset.msgId = msg.id;

        const senderName = escapeHtml(msg.pengirim_name);
        const avatarChar = escapeHtml(msg.pengirim_name.charAt(0).toUpperCase());
        const avatarColor = msg.is_me ? 'bg-primary-600' : 'bg-slate-500';

        wrapper.innerHTML = `
            <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs font-bold shadow-sm ${avatarColor}">
                ${avatarChar}
            </div>
            <div class="min-w-0 max-w-[75%] space-y-1">
                <p class="text-xs text-gray-400 ${msg.is_me ? 'text-right' : ''} px-1">
                    ${msg.is_me ? 'Saya' : senderName} · ${escapeHtml(msg.time)}
                </p>
                <div class="${bubbleClasses(msg)}">
                    ${bubbleBody(msg)}
                </div>
                ${deleteButton(msg)}
            </div>`;

        return wrapper;
    }

    function markBubbleDeleted(wrapper, msg) {
        const bubble = wrapper.querySelector('.msg-bubble');
        if (bubble) {
            bubble.className = bubbleClasses(msg);
            bubble.innerHTML = bubbleBody(msg);
        }
        wrapper.querySelector('.msg-delete-btn')?.remove();
    }

    function upsertMessages(messages) {
        if (!messages.length) return;

        const empty = msgBody.querySelector('.flex.flex-col.items-center');
        if (empty) empty.remove();

        const shouldScroll = isAtBottom();
        messages.forEach(msg => {
            const existing = msgBody.querySelector(`[data-msg-id="${msg.id}"]`);
            if (existing) {
                if (msg.is_deleted) {
                    markBubbleDeleted(existing, msg);
                }
                return;
            }

            if (msg.id <= lastId && !msg.is_deleted) return;
            msgBody.appendChild(buildBubble(msg));
            lastId = Math.max(lastId, msg.id);
        });
        if (shouldScroll) scrollToBottom();
    }

    async function poll() {
        try {
            const res = await fetch(`${fetchUrl}?after_id=${lastId}&since=${encodeURIComponent(since)}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) return;
            const data = await res.json();
            since = new Date().toISOString();
            upsertMessages(data);
        } catch (_) {}
    }

    const firstUnread = document.getElementById('msg-first-unread');
    if (firstUnread) {
        firstUnread.scrollIntoView({ block: 'start' });
        firstUnread.style.transition = 'background 1s ease';
        firstUnread.style.background = 'rgba(239,68,68,0.08)';
        firstUnread.style.borderRadius = '12px';
        setTimeout(() => { firstUnread.style.background = ''; }, 2500);
    } else {
        scrollToBottom();
    }

    setInterval(poll, 3000);

    function showError(message) {
        errorText.textContent = message;
        errorText.classList.toggle('hidden', !message);
    }

    function clearFile() {
        msgFile.value = '';
        fileName.textContent = '';
        filePreview.classList.add('hidden');
        filePreview.classList.remove('flex');
    }

    fileBtn.addEventListener('click', () => msgFile.click());
    fileRemove.addEventListener('click', clearFile);
    msgFile.addEventListener('change', function () {
        const file = msgFile.files[0];
        showError('');
        if (!file) {
            clearFile();
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            clearFile();
            showError('Ukuran lampiran maksimal 10 MB.');
            return;
        }
        fileName.textContent = `${file.name} (${formatBytes(file.size)})`;
        filePreview.classList.remove('hidden');
        filePreview.classList.add('flex');
    });

    msgInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            msgForm.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
        }
    });

    msgBody.addEventListener('click', async function (e) {
        const btn = e.target.closest('.msg-delete-btn');
        if (!btn) return;

        const messageId = btn.dataset.msgId;
        if (!messageId || !confirm('Hapus pesan ini untuk semua orang?')) return;

        btn.disabled = true;
        try {
            const res = await fetch(destroyUrlTemplate.replace('__ID__', messageId), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (res.ok) {
                const msg = await res.json();
                upsertMessages([msg]);
            } else {
                showError('Pesan gagal dihapus. Silakan coba lagi.');
                btn.disabled = false;
            }
        } catch (_) {
            showError('Koneksi bermasalah. Silakan coba lagi.');
            btn.disabled = false;
        }
    });

    msgForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const text = msgInput.value.trim();
        const file = msgFile.files[0];
        if (!text && !file) return;

        msgInput.disabled = true;
        msgFile.disabled  = true;
        fileBtn.disabled  = true;
        msgBtn.disabled   = true;
        showError('');

        try {
            const formData = new FormData();
            if (text) formData.append('isi_pesan', text);
            if (file) formData.append('attachment', file);

            const res = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            if (res.ok) {
                const msg = await res.json();
                upsertMessages([msg]);
                msgInput.value = '';
                msgInput.style.height = 'auto';
                clearFile();
            } else if (res.status === 422) {
                const data = await res.json();
                showError(Object.values(data.errors || {}).flat()[0] || 'Lampiran tidak valid.');
            } else {
                showError('Pesan gagal dikirim. Silakan coba lagi.');
            }
        } catch (_) {
            showError('Koneksi bermasalah. Silakan coba lagi.');
        }

        msgInput.disabled = false;
        msgFile.disabled  = false;
        fileBtn.disabled  = false;
        msgBtn.disabled   = false;
        msgInput.focus();
    });
})();
</script>
@endpush

{{-- Chart.js — dimuat hanya jika analytics siap --}}
@if($analyticsReady)
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Shared tooltip options
    const tooltipDefaults = {
        backgroundColor: 'rgba(17,24,39,0.92)',
        titleColor: '#f9fafb',
        bodyColor: '#d1d5db',
        padding: 10,
        cornerRadius: 8,
        displayColors: true,
        callbacks: {
            label: function(ctx) {
                return ' ' + ctx.label + ': ' + ctx.raw + ' orang';
            }
        }
    };

    // ── 1. Bar Chart — Kategori Lomba ────────────────────────────────────
    @if($kategoriStats->isNotEmpty())
    const ctxKat = document.getElementById('chartKategoriLomba');
    if (ctxKat) {
        new Chart(ctxKat, {
            type: 'bar',
            data: {
                labels: @json($kategoriStats->pluck('nama')),
                datasets: [
                    {
                        label: 'Terdaftar',
                        data: @json($kategoriStats->pluck('terdaftar')),
                        backgroundColor: 'rgba(37,99,235,0.85)',
                        borderRadius: 6,
                        borderSkipped: false,
                    },
                    {
                        label: 'Kuota',
                        data: @json($kategoriStats->pluck('kuota')),
                        backgroundColor: 'rgba(209,213,219,0.7)',
                        borderRadius: 6,
                        borderSkipped: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 16, font: { size: 12 } } },
                    tooltip: { ...tooltipDefaults, callbacks: { label: ctx => ' ' + ctx.dataset.label + ': ' + ctx.raw } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: 'rgba(0,0,0,0.04)' } },
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } }
                }
            }
        });
    }
    @endif

    // ── 2. Donut Chart — Distribusi Gender ───────────────────────────────
    @php
        $genderCollection = collect($stats['gender']);
        $genderLabels = $genderCollection->map(fn($v, $k) => $k === 'L' ? 'Laki-laki' : 'Perempuan')->values();
        $genderData   = $genderCollection->values();
    @endphp
    const ctxGender = document.getElementById('chartGender');
    if (ctxGender) {
        new Chart(ctxGender, {
            type: 'doughnut',
            data: {
                labels: @json($genderLabels),
                datasets: [{
                    data: @json($genderData),
                    backgroundColor: ['rgba(59,130,246,0.85)', 'rgba(244,114,182,0.85)'],
                    borderColor: ['rgba(37,99,235,1)', 'rgba(236,72,153,1)'],
                    borderWidth: 2,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17,24,39,0.92)',
                        titleColor: '#f9fafb',
                        bodyColor: '#d1d5db',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? Math.round(ctx.raw / total * 100) : 0;
                                return ' ' + ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // ── 3. Bar Chart — Sebaran Usia ──────────────────────────────────────
    @php
        $usiaCollection = collect($usiaGroups);
        $usiaLabels = $usiaCollection->keys();
        $usiaData   = $usiaCollection->values();
    @endphp
    const ctxUsia = document.getElementById('chartUsia');
    if (ctxUsia) {
        new Chart(ctxUsia, {
            type: 'bar',
            data: {
                labels: @json($usiaLabels),
                datasets: [{
                    label: 'Jumlah Peserta',
                    data: @json($usiaData),
                    backgroundColor: '#C078F8',
                    hoverBackgroundColor: '#a855f7',
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17,24,39,0.92)',
                        titleColor: '#f9fafb',
                        bodyColor: '#d1d5db',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => ' ' + ctx.raw + ' peserta'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { size: 11 } },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });
    }

    // ── 4. Bar Chart — Revenue per Kategori ─────────────────────────────
    @if($totalRevenue > 0)
    const ctxRevenue = document.getElementById('chartRevenue');
    if (ctxRevenue) {
        new Chart(ctxRevenue, {
            type: 'bar',
            data: {
                labels: @json($revenueStats->pluck('nama')),
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: @json($revenueStats->pluck('revenue')),
                    backgroundColor: 'rgba(16,185,129,0.85)',
                    hoverBackgroundColor: 'rgba(5,150,105,1)',
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17,24,39,0.92)',
                        titleColor: '#f9fafb',
                        bodyColor: '#d1d5db',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                return ' Rp ' + ctx.raw.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 11 },
                            callback: function(value) {
                                if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                                if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                                return 'Rp ' + value;
                            }
                        },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });
    }
    @endif
});
</script>
@endpush
@endif
@endsection
