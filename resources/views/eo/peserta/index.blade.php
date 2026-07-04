@extends('layouts.app')
@section('title', 'Data Peserta')
@section('nav_peserta', 'active')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Data Peserta</h1>

    <div class="card">
        <p class="text-gray-600 text-sm mb-4">Pilih event untuk melihat atau mengupload data peserta.</p>

        @if($events->isEmpty())
            <p class="text-gray-400 text-center py-8">Belum ada event tersedia.</p>
        @else
            <div class="space-y-3">
                @foreach($events as $event)
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <div>
                        <p class="font-medium">{{ $event->nama_event }}</p>
                        <p class="text-sm text-gray-500">{{ $event->tanggal_event->format('d M Y') }} • {{ $event->peserta()->count() }} peserta</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('eo.events.show', $event) }}" class="btn-secondary text-xs py-1.5">Lihat Detail</a>
                        <a href="{{ route('eo.events.upload-csv', $event) }}" class="btn-primary text-xs py-1.5">Upload CSV</a>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
