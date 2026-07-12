@extends('layouts.app')
@section('title', 'Upload Data Peserta')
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
            <h1 class="text-2xl font-bold text-gray-900">Upload Data Peserta</h1>
            <p class="text-gray-500 text-sm">{{ $event->nama_event }}</p>
        </div>
    </div>

    @if(session('error'))
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if(session('import_errors'))
    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        <p class="font-semibold mb-2">Detail error import:</p>
        <ul class="list-disc pl-5 space-y-1">
            @foreach(session('import_errors') as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <a href="{{ route('eo.events.peserta-template', $event) }}" class="inline-flex mt-3 text-sm font-semibold text-primary-600 hover:underline">
            Unduh template standar
        </a>
    </div>
    @endif

    @if($event->kategoriLomba->isEmpty())
    <div class="card border-yellow-200 bg-yellow-50">
        <p class="text-yellow-800 text-sm">Event ini belum memiliki kategori lomba. Client harus mendefinisikan kategori lomba terlebih dahulu sebelum import peserta.</p>
    </div>
    @else
    <div class="card">
        <div class="flex items-center justify-between gap-3 mb-3 flex-wrap">
            <h2 class="text-sm font-semibold text-gray-700">Kategori Lomba yang Valid</h2>
            <a href="{{ route('eo.events.peserta-template', $event) }}" class="text-xs font-semibold text-primary-600 hover:underline">
                Unduh Template CSV
            </a>
        </div>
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
                <label class="form-label">File CSV / Excel <span class="text-red-500">*</span></label>
                <input type="file" name="csv_file" accept=".csv,.txt,.xlsx,.xls" required
                    class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg px-3 py-2">
                <p class="text-xs text-gray-400 mt-1">Format CSV atau Excel (.xlsx), maks 5MB. Jika Excel gagal, ekspor ke CSV.</p>
            </div>

            <div class="bg-blue-50 rounded-lg p-4 text-sm space-y-2">
                <p class="font-medium text-blue-800">Format kolom:</p>
                <code class="text-blue-700 text-xs font-mono block">id_pendaftaran, nama_peserta, gender, usia, kategori, ukuran_jersey, waktu_daftar, nominal_pembayaran</code>
                <p class="text-blue-600 text-xs"><strong>kategori</strong> wajib match salah satu kategori lomba di atas.</p>
                <p class="text-blue-600 text-xs"><strong>gender</strong>: L atau P · <strong>usia</strong>: angka wajib</p>
                <p class="text-blue-600 text-xs"><strong>nominal_pembayaran</strong>: angka dalam Rupiah (contoh: 150000). Kosongkan jika 0.</p>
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
