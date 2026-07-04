@extends('layouts.app')
@section('title', $event->nama_event)
@section('nav_events', 'active')

@section('content')
<div class="space-y-6">
    <div class="flex items-start justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('client.events.index') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $event->nama_event }}</h1>
                <p class="text-gray-500 text-sm mt-0.5">Jenis: {{ $event->kategori_event }} • {{ $event->tanggal_event->format('d M Y') }}</p>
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
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card text-center py-4">
            <div class="text-2xl font-bold text-gray-900">{{ $stats['jumlah_peserta'] }}/{{ number_format($event->target_peserta) }}</div>
            <div class="text-xs text-gray-500 mt-1">Peserta / Target</div>
        </div>
        <div class="card text-center py-4">
            <div class="text-2xl font-bold text-primary-600">{{ $capaiTarget }}%</div>
            <div class="text-xs text-gray-500 mt-1">Pencapaian Target</div>
        </div>
        <div class="card text-center py-4">
            <div class="text-2xl font-bold text-gray-900">{{ $event->kategoriLomba->count() }}</div>
            <div class="text-xs text-gray-500 mt-1">Kategori Lomba</div>
        </div>
        <div class="card text-center py-4">
            <div class="text-2xl font-bold text-gray-900">{{ max(0, $event->target_peserta - $stats['jumlah_peserta']) }}</div>
            <div class="text-xs text-gray-500 mt-1">Sisa Kuota</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            {{-- Kategori Lomba + kuota --}}
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">Kategori Lomba & Kuota</h2>
                @if($kategoriStats->isEmpty())
                    <p class="text-gray-400 text-sm">Belum ada kategori lomba didefinisikan.</p>
                @else
                    <div class="space-y-4 mb-6">
                        @foreach($kategoriStats as $kat)
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium">{{ $kat['nama'] }}</span>
                                <span class="text-gray-600">{{ $kat['terdaftar'] }}/{{ $kat['kuota'] }} ({{ $kat['persen'] }}%)</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5">
                                <div class="h-2.5 rounded-full {{ $kat['persen'] >= 90 ? 'bg-red-500' : ($kat['persen'] >= 70 ? 'bg-yellow-500' : 'bg-primary-600') }}"
                                    style="width: {{ $kat['persen'] }}%"></div>
                            </div>
                            @if($kat['persen'] >= 90)
                                <p class="text-xs text-red-500 mt-1">⚠ Kuota hampir penuh — sisa {{ $kat['sisa'] }} slot</p>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    @if($stats['jumlah_peserta'] > 0)
                    <div class="h-64">
                        <canvas id="chartKategoriLomba"></canvas>
                    </div>
                    @endif
                @endif
            </div>

            {{-- Demografi --}}
            @if($stats['jumlah_peserta'] > 0)
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">Demografi Peserta</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm font-medium text-gray-700 mb-2">Gender</p>
                        @foreach($stats['gender'] as $gender => $count)
                        <div class="flex items-center justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            <span class="font-medium">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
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

            {{-- Progress EO --}}
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">Progress Penyelenggaraan</h2>
                @if($event->progress->isEmpty())
                    <p class="text-gray-400 text-sm">Belum ada progress dari EO.</p>
                @else
                    <div class="space-y-3">
                        @foreach($event->progress as $prog)
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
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
                        <div class="w-8 h-8 rounded-full bg-blue-500 flex-shrink-0 flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
                        </div>
                        <div class="max-w-xs lg:max-w-md">
                            <div class="text-xs text-gray-400 mb-1">{{ $msg->pengirim->name }} • {{ $msg->created_at->diffForHumans() }}</div>
                            <div class="p-3 rounded-2xl text-sm bg-gray-100">{{ $msg->isi_pesan }}</div>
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

        {{-- AI --}}
        <div class="space-y-6">
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">AI Analytics</h2>
                @if(session('ai_response'))
                <div class="mb-4 p-3 bg-purple-50 border border-purple-200 rounded-lg">
                    <p class="text-xs text-purple-600 font-medium mb-1">Pertanyaan: {{ session('ai_question') }}</p>
                    <p class="text-sm text-gray-800">{{ session('ai_response') }}</p>
                </div>
                @endif
                <form method="POST" action="{{ route('client.events.chat', $event) }}" class="space-y-3">
                    @csrf
                    <textarea name="pertanyaan" rows="3" class="form-input" placeholder="Tanyakan tentang event ini..."></textarea>
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-medium py-2 rounded-lg text-sm">Tanya AI</button>
                </form>
            </div>

            <div class="card text-sm">
                <h3 class="font-semibold mb-2">Info Event</h3>
                <p class="text-gray-400">Jenis Event</p>
                <p class="font-medium mb-2">{{ $event->kategori_event }}</p>
                <p class="text-gray-400">Tanggal</p>
                <p class="font-medium">{{ $event->tanggal_event->format('l, d F Y') }}</p>
            </div>
        </div>
    </div>
</div>

@if($stats['jumlah_peserta'] > 0 && $kategoriStats->isNotEmpty())
@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush
@push('scripts')
<script>
new Chart(document.getElementById('chartKategoriLomba'), {
    type: 'bar',
    data: {
        labels: @json($kategoriStats->pluck('nama')),
        datasets: [
            {
                label: 'Terdaftar',
                data: @json($kategoriStats->pluck('terdaftar')),
                backgroundColor: 'rgba(37, 99, 235, 0.7)',
            },
            {
                label: 'Kuota',
                data: @json($kategoriStats->pluck('kuota')),
                backgroundColor: 'rgba(209, 213, 219, 0.7)',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
@endpush
@endif
@endsection
