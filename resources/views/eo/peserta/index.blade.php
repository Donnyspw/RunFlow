@extends('layouts.app')
@section('title', 'Data Peserta')
@section('nav_peserta', 'active')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Data Peserta</h1>

    <div class="card">
        @if($events->isEmpty())
            <p class="text-gray-400 text-center py-8">Belum ada event tersedia.</p>
        @else
            <div class="space-y-4">
                @foreach($events as $event)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start justify-between flex-wrap gap-3">
                        <div>
                            <p class="font-medium">{{ $event->nama_event }}</p>
                            <p class="text-sm text-gray-500">{{ $event->tanggal_event->format('d M Y') }} • {{ $event->peserta->count() }} peserta • Jenis: {{ $event->kategori_event }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('eo.events.peserta', $event) }}" class="btn-secondary text-xs py-1.5">Lihat Peserta</a>
                            @if($event->kategoriLomba->isNotEmpty())
                            <a href="{{ route('eo.events.upload-csv', $event) }}" class="btn-primary text-xs py-1.5">Upload CSV</a>
                            @endif
                        </div>
                    </div>
                    @if($event->kategoriLomba->isNotEmpty())
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($event->kategoriLomba as $kat)
                        @php $terdaftar = $event->peserta->where('id_kategori_lomba', $kat->id)->count(); @endphp
                        <span class="text-xs px-2 py-1 bg-gray-100 rounded text-gray-600">
                            {{ $kat->nama_kategori }}: {{ $terdaftar }}/{{ $kat->kuota }}
                        </span>
                        @endforeach
                    </div>
                    @else
                    <p class="mt-2 text-xs text-yellow-600">Belum ada kategori lomba didefinisikan Client.</p>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
