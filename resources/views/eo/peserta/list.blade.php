@extends('layouts.app')
@section('title', 'Daftar Peserta — ' . $event->nama_event)
@section('nav_peserta', 'active')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('eo.events.show', $event) }}" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Daftar Peserta</h1>
                <p class="text-gray-500 text-sm">{{ $event->nama_event }}</p>
            </div>
        </div>
        <a href="{{ route('eo.events.upload-csv', $event) }}" class="btn-primary text-sm">Upload CSV</a>
    </div>

    {{-- Filter kategori --}}
    @if($event->kategoriLomba->isNotEmpty())
    <div class="card py-3">
        <form method="GET" class="flex flex-wrap gap-2 items-center">
            <span class="text-sm text-gray-600">Filter kategori:</span>
            <a href="{{ route('eo.events.peserta', $event) }}"
                class="text-xs px-3 py-1.5 rounded-lg {{ !request('kategori') ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                Semua
            </a>
            @foreach($event->kategoriLomba as $kat)
            <a href="{{ route('eo.events.peserta', ['event' => $event, 'kategori' => $kat->id]) }}"
                class="text-xs px-3 py-1.5 rounded-lg {{ request('kategori') == $kat->id ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $kat->nama_kategori }}
            </a>
            @endforeach
        </form>
    </div>
    @endif

    <div class="card">
        @if($peserta->isEmpty())
            <p class="text-gray-400 text-center py-12">Belum ada peserta{{ request('kategori') ? ' untuk kategori ini' : '' }}.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-500 uppercase border-b">
                            <th class="pb-3 pr-4">ID Pendaftaran</th>
                            <th class="pb-3 pr-4">Nama</th>
                            <th class="pb-3 pr-4">Kategori Lomba</th>
                            <th class="pb-3 pr-4">Gender</th>
                            <th class="pb-3 pr-4">Usia</th>
                            <th class="pb-3 pr-4">Jersey</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($peserta as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 pr-4 text-gray-500">{{ $p->id_pendaftaran ?: '—' }}</td>
                            <td class="py-3 pr-4 font-medium">{{ $p->nama_peserta }}</td>
                            <td class="py-3 pr-4">
                                <span class="text-xs px-2 py-0.5 bg-primary-50 text-primary-700 rounded">{{ $p->kategori ?: '—' }}</span>
                            </td>
                            <td class="py-3 pr-4">{{ $p->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="py-3 pr-4">{{ $p->usia ?? '—' }}</td>
                            <td class="py-3 pr-4">{{ $p->ukuran_jersey ?: '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $peserta->links() }}</div>
        @endif
    </div>
</div>
@endsection
