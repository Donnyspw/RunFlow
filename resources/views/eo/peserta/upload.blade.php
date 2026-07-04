@extends('layouts.app')
@section('title', 'Upload CSV Peserta')
@section('nav_peserta', 'active')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('eo.data-peserta') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Upload CSV Peserta</h1>
            <p class="text-gray-500 text-sm">{{ $event->nama_event }}</p>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('eo.events.upload-csv.store', $event) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="form-label">File CSV <span class="text-red-500">*</span></label>
                <input type="file" name="csv_file" accept=".csv,.txt" required
                    class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg px-3 py-2 file:mr-4 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                <p class="text-xs text-gray-400 mt-1">Format CSV, maks 5MB.</p>
            </div>

            <div class="bg-blue-50 rounded-lg p-4 text-sm">
                <p class="font-medium text-blue-800 mb-2">Format CSV yang diharapkan:</p>
                <code class="text-blue-700 text-xs font-mono">id_pendaftaran, nama_peserta, gender, usia, kategori, ukuran_jersey, waktu_daftar</code>
                <p class="text-blue-600 text-xs mt-2">Kolom <strong>gender</strong>: L (Laki-laki) atau P (Perempuan)</p>
                <p class="text-blue-600 text-xs">Baris pertama adalah header, data dimulai baris kedua.</p>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Import Peserta</button>
                <a href="{{ route('eo.data-peserta') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
