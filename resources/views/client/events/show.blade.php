@extends('layouts.app')
@section('title', $event->nama_event)
@section('nav_events', 'active')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('client.events.index') }}" class="w-9 h-9 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 hover:text-gray-600 hover:border-gray-300 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $event->nama_event }}</h1>
                <p class="text-gray-400 text-sm mt-0.5 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    {{ $event->kategori_event }}
                    <span class="text-gray-300">·</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $event->tanggal_event->format('d M Y') }}
                </p>
            </div>
        </div>
        @include('components.status-badge', ['status' => $event->status_event])
    </div>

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

                    @if($stats['jumlah_peserta'] > 0)
                    <div class="h-64 mt-4">
                        <canvas id="chartKategoriLomba"></canvas>
                    </div>
                    @endif
                @endif
            </div>

            {{-- ============================================================ --}}
            {{-- DEMOGRAFI PESERTA — Grafik Interaktif (FR-003)               --}}
            {{-- ============================================================ --}}
            @if($stats['jumlah_peserta'] > 0)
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
                                    'On Progress' => 'bg-blue-500',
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

            {{-- Pesan --}}
            <div class="card">
                <h2 class="text-lg font-bold text-gray-900 mb-5">Percakapan dengan EO</h2>
                <div class="space-y-3 max-h-80 overflow-y-auto mb-4 pr-1">
                    @forelse($event->messages as $msg)
                    @php $isMe = $msg->id_pengirim === auth()->id(); @endphp
                    <div class="flex gap-3 {{ $isMe ? 'flex-row-reverse' : '' }}">
                        <div class="w-8 h-8 rounded-full {{ $isMe ? 'bg-primary-600' : 'bg-accent-500' }} flex-shrink-0 flex items-center justify-center text-white text-xs font-bold shadow-sm">
                            {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
                        </div>
                        <div class="max-w-xs lg:max-w-md">
                            <div class="text-xs text-gray-400 mb-1 {{ $isMe ? 'text-right' : '' }}">{{ $msg->pengirim->name }} · {{ $msg->created_at->diffForHumans() }}</div>
                            <div class="p-3 rounded-2xl text-sm {{ $isMe ? 'bg-primary-600 text-white rounded-tr-md' : 'bg-gray-100 text-gray-800 rounded-tl-md' }}">{{ $msg->isi_pesan }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <svg class="w-10 h-10 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        <p class="text-gray-400 text-sm">Belum ada pesan. Mulai percakapan!</p>
                    </div>
                    @endforelse
                </div>
                <form method="POST" action="{{ route('client.messages.store', $event) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="isi_pesan" class="form-input flex-1 rounded-xl" placeholder="Tulis pesan ke EO..." required>
                    <button type="submit" class="btn-primary rounded-xl whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Kirim
                    </button>
                </form>
            </div>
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
                        <a href="{{ Storage::url($event->file_tor) }}" target="_blank"
                           class="flex items-center gap-2 text-primary-600 hover:text-primary-700 text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Download File TOR
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- AI Analytics --}}
            <div class="rounded-2xl overflow-hidden border border-purple-200 shadow-sm">
                {{-- Header --}}
                <div class="bg-gradient-to-r from-purple-600 to-pink-500 px-5 py-4 flex items-center gap-3">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-sm">AI Analytics</h3>
                        <p class="text-purple-200 text-xs">Didukung Gemini AI</p>
                    </div>
                </div>

                <div class="bg-white p-5 space-y-4">
                    {{-- Response bubble --}}
                    @if(session('ai_response'))
                    <div class="space-y-2">
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div class="flex-1 bg-gray-50 rounded-2xl rounded-tl-md px-4 py-2.5 text-sm text-gray-700 leading-relaxed">
                                {{ session('ai_question') }}
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
                            </div>
                            <div class="flex-1 bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-100 rounded-2xl rounded-tl-md px-4 py-3 text-sm text-gray-700 leading-relaxed">
                                {!! nl2br(e(session('ai_response'))) !!}
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-gray-100"></div>
                    @endif

                    {{-- Input form --}}
                    <form method="POST" action="{{ route('client.events.chat', $event) }}" id="ai-form">
                        @csrf
                        <div class="relative">
                            <textarea
                                name="pertanyaan"
                                id="ai-textarea"
                                rows="3"
                                maxlength="500"
                                class="w-full px-4 py-3 pr-12 text-sm text-gray-800 bg-gray-50 border border-gray-200 rounded-2xl resize-none focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent placeholder-gray-400 transition-all"
                                placeholder="Tanya sesuatu tentang event ini…&#10;Contoh: Kategori mana yang paling diminati?"
                                oninput="document.getElementById('char-count').textContent = this.value.length"
                            ></textarea>
                            <button
                                type="submit"
                                title="Kirim pertanyaan"
                                class="absolute bottom-3 right-3 w-8 h-8 bg-gradient-to-br from-purple-600 to-pink-500 hover:from-purple-700 hover:to-pink-600 text-white rounded-xl flex items-center justify-center transition-all shadow-sm hover:shadow active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </button>
                        </div>
                        <div class="flex items-center justify-between mt-2 px-1">
                            <div class="flex gap-1.5 flex-wrap">
                                <button type="button" onclick="fillPrompt('Bagaimana progres pendaftaran peserta?')"
                                    class="text-xs text-purple-600 bg-purple-50 hover:bg-purple-100 border border-purple-200 px-2.5 py-1 rounded-full transition-colors">
                                    Progres pendaftaran
                                </button>
                                <button type="button" onclick="fillPrompt('Kategori lomba mana yang paling diminati?')"
                                    class="text-xs text-purple-600 bg-purple-50 hover:bg-purple-100 border border-purple-200 px-2.5 py-1 rounded-full transition-colors">
                                    Kategori terpopuler
                                </button>
                            </div>
                            <span class="text-xs text-gray-400"><span id="char-count">0</span>/500</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js — dimuat jika ada data peserta --}}
@if($stats['jumlah_peserta'] > 0)
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush
@push('scripts')
<script>
function fillPrompt(text) {
    const ta = document.getElementById('ai-textarea');
    if (!ta) return;
    ta.value = text;
    document.getElementById('char-count').textContent = text.length;
    ta.focus();
}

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
});
</script>
@endpush
@endif
@endsection
