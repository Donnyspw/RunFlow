@extends('layouts.app')
@section('title', 'Data Peserta')
@section('nav_peserta', 'active')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Data Peserta</h1>
        <p class="text-gray-400 text-sm mt-1">Ringkasan peserta per event</p>
    </div>

    <div class="card">
        @if($events->isEmpty())
            <div class="text-center py-16">
                <div class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-gray-500 font-medium">Belum ada event tersedia.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($events as $event)
                <div class="border border-gray-200 rounded-xl p-5 hover:border-gray-300 hover:shadow-sm transition-all">
                    <div class="flex items-start justify-between flex-wrap gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">{{ $event->nama_event }}</p>
                                <p class="text-sm text-gray-400 mt-0.5 flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $event->tanggal_event->format('d M Y') }}
                                    <span class="text-gray-300">·</span>
                                    <span class="font-semibold text-gray-600">{{ $event->peserta->count() }}</span> peserta
                                    <span class="text-gray-300">·</span>
                                    {{ $event->kategori_event }}
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('eo.events.peserta', $event) }}" class="btn-secondary text-xs py-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Lihat Peserta
                            </a>
                            @if($event->kategoriLomba->isNotEmpty())
                            <a href="{{ route('eo.events.upload-csv', $event) }}" class="btn-primary text-xs py-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                Upload CSV
                            </a>
                            @endif
                        </div>
                    </div>

                    @if($event->kategoriLomba->isNotEmpty())
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($event->kategoriLomba as $kat)
                        @php $terdaftar = $event->peserta->where('id_kategori_lomba', $kat->id)->count(); @endphp
                        <div class="flex items-center gap-1.5 text-xs px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg">
                            <span class="font-semibold text-gray-700">{{ $kat->nama_kategori }}</span>
                            <span class="text-gray-400">·</span>
                            <span class="text-gray-600">{{ $terdaftar }}/{{ $kat->kuota }}</span>
                            @if($terdaftar >= $kat->kuota)
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                            @elseif($terdaftar > 0)
                                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                            @else
                                <span class="w-1.5 h-1.5 bg-gray-300 rounded-full"></span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="mt-3 text-xs text-amber-600 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        Belum ada kategori lomba — Client harus mendefinisikan terlebih dahulu
                    </p>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
