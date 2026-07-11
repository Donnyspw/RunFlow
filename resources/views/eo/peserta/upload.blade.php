@extends('layouts.app')
@section('title', 'Upload CSV Peserta')
@section('nav_peserta', 'active')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('eo.events.show', $event) }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Upload CSV Peserta</h1>
            <p class="text-gray-500 text-sm">{{ $event->nama_event }}</p>
        </div>
    </div>

    @if($event->kategoriLomba->isEmpty())
    <div class="card border-yellow-200 bg-yellow-50">
        <p class="text-yellow-800 text-sm">Event ini belum memiliki kategori lomba. Client harus mendefinisikan kategori lomba terlebih dahulu sebelum import peserta.</p>
    </div>
    @else
    <div class="card">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Kategori Lomba yang Valid</h2>
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach($event->kategoriLomba as $kat)
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-50 text-primary-700">
                {{ $kat->nama_kategori }} (kuota: {{ $kat->kuota }})
            </span>
            @endforeach
        </div>

        <form method="POST" action="{{ route('eo.events.upload-csv.store', $event) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="form-label">File CSV <span class="text-red-500">*</span></label>
                <input type="file" name="csv_file" accept=".csv,.txt" required
                    class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg px-3 py-2">
                <p class="text-xs text-gray-400 mt-1">Format CSV, maks 5MB.</p>
            </div>

            <div class="bg-blue-50 rounded-lg p-4 text-sm space-y-2">
                <p class="font-medium text-blue-800">Format CSV:</p>
                <code class="text-blue-700 text-xs font-mono block">id_pendaftaran, nama_peserta, gender, usia, kategori, ukuran_jersey, waktu_daftar, nominal_pembayaran</code>
                <p class="text-blue-600 text-xs"><strong>kategori</strong> wajib match salah satu kategori lomba di atas.</p>
                <p class="text-blue-600 text-xs"><strong>nominal_pembayaran</strong>: angka dalam Rupiah (contoh: 150000). Kosongkan jika 0.</p>
                <p class="text-blue-600 text-xs">Normalisasi otomatis: <code>5km</code> → <code>5K</code>, <code>10 km</code> → <code>10K</code>, <code>fun run</code> → <code>Fun Run</code></p>
                <p class="text-blue-600 text-xs"><strong>gender</strong>: L atau P</p>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Import Peserta</button>
                <a href="{{ route('eo.events.show', $event) }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
