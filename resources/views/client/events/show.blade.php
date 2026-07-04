@extends('layouts.app')
@section('title', $event->nama_event)
@section('nav_events', 'active')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('client.events.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $event->nama_event }}</h1>
                <p class="text-gray-500 text-sm mt-0.5">{{ $event->kategori_event }} • {{ $event->tanggal_event->format('d M Y') }}</p>
            </div>
        </div>
        @include('components.status-badge', ['status' => $event->status_event])
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left column --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Event Info --}}
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">Informasi Event</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-400">Target Peserta</p>
                        <p class="font-medium">{{ number_format($event->target_peserta) }} orang</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Peserta Terdaftar</p>
                        <p class="font-medium">{{ $stats['jumlah_peserta'] }} orang</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Tanggal</p>
                        <p class="font-medium">{{ $event->tanggal_event->format('l, d F Y') }}</p>
                    </div>
                    @if($event->file_tor)
                    <div>
                        <p class="text-gray-400">File TOR</p>
                        <a href="{{ Storage::url($event->file_tor) }}" target="_blank" class="text-primary-600 hover:underline text-sm font-medium">Download TOR</a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- KPI / Stats --}}
            @if($stats['jumlah_peserta'] > 0)
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">Analitik Peserta</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Gender --}}
                    <div>
                        <p class="text-sm font-medium text-gray-700 mb-2">Gender</p>
                        @foreach($stats['gender'] as $gender => $count)
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            <span class="font-medium">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
                    {{-- Kategori --}}
                    <div>
                        <p class="text-sm font-medium text-gray-700 mb-2">Kategori</p>
                        @foreach($stats['kategori'] as $kat => $count)
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $kat ?: 'N/A' }}</span>
                            <span class="font-medium">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
                    {{-- Usia --}}
                    <div>
                        <p class="text-sm font-medium text-gray-700 mb-2">Usia</p>
                        @foreach($usiaGroups as $label => $count)
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $label }}</span>
                            <span class="font-medium">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Progress --}}
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">Progress Penyelenggaraan</h2>
                @if($event->progress->isEmpty())
                    <p class="text-gray-400 text-sm">Belum ada progress dari EO.</p>
                @else
                    <div class="space-y-3">
                        @foreach($event->progress as $prog)
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <div class="mt-0.5">
                                @if($prog->status_tahapan === 'Done')
                                    <div class="w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                @elseif($prog->status_tahapan === 'On Progress')
                                    <div class="w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center">
                                        <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                    </div>
                                @else
                                    <div class="w-5 h-5 bg-gray-300 rounded-full"></div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium">{{ $prog->nama_tahapan }}</p>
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
                <h2 class="text-lg font-semibold mb-4">Percakapan</h2>

                <div class="space-y-3 max-h-80 overflow-y-auto mb-4">
                    @forelse($event->messages as $msg)
                    <div class="flex gap-3 {{ $msg->id_pengirim === auth()->id() ? 'flex-row-reverse' : '' }}">
                        <div class="w-8 h-8 rounded-full bg-{{ $msg->pengirim->isClient() ? 'blue' : 'orange' }}-500 flex-shrink-0 flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
                        </div>
                        <div class="max-w-xs lg:max-w-md">
                            <div class="text-xs text-gray-400 mb-1 {{ $msg->id_pengirim === auth()->id() ? 'text-right' : '' }}">
                                {{ $msg->pengirim->name }} ({{ $msg->pengirim->role }}) • {{ $msg->created_at->diffForHumans() }}
                            </div>
                            <div class="p-3 rounded-2xl text-sm {{ $msg->id_pengirim === auth()->id() ? 'bg-primary-600 text-white rounded-tr-sm' : 'bg-gray-100 text-gray-800 rounded-tl-sm' }}">
                                {{ $msg->isi_pesan }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-400 text-sm text-center py-4">Belum ada pesan.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('client.messages.store', $event) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="isi_pesan" class="form-input flex-1" placeholder="Tulis pesan ke EO..." required>
                    <button type="submit" class="btn-primary whitespace-nowrap">Kirim</button>
                </form>
            </div>
        </div>

        {{-- Right column: AI Chat --}}
        <div class="space-y-6">
            <div class="card">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold">AI Analytics</h2>
                </div>

                @if(session('ai_response'))
                <div class="mb-4 p-3 bg-purple-50 border border-purple-200 rounded-lg">
                    <p class="text-xs text-purple-600 font-medium mb-1">Pertanyaan: {{ session('ai_question') }}</p>
                    <p class="text-sm text-gray-800">{{ session('ai_response') }}</p>
                </div>
                @endif

                <form method="POST" action="{{ route('client.events.chat', $event) }}" class="space-y-3">
                    @csrf
                    <textarea name="pertanyaan" rows="3" class="form-input" placeholder="Tanyakan sesuatu tentang event ini, misalnya: Bagaimana tren pendaftaran peserta?"></textarea>
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-medium py-2 rounded-lg transition text-sm">
                        Tanya AI
                    </button>
                </form>

                <p class="text-xs text-gray-400 mt-3">Powered by Gemini AI</p>
            </div>
        </div>
    </div>
</div>
@endsection
