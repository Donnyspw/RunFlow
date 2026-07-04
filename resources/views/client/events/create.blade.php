@extends('layouts.app')
@section('title', 'Buat Event Baru')
@section('nav_events', 'active')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('client.events.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Buat Event Baru</h1>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('client.events.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="form-label">Nama Event <span class="text-red-500">*</span></label>
                <input type="text" name="nama_event" value="{{ old('nama_event') }}" required
                    class="form-input" placeholder="Contoh: Jakarta Fun Run 2025">
            </div>

            <div>
                <label class="form-label">Kategori Event <span class="text-red-500">*</span></label>
                <input type="text" name="kategori_event" value="{{ old('kategori_event') }}" required
                    class="form-input" placeholder="Contoh: Fun Run, Marathon, 5K, 10K">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Target Peserta <span class="text-red-500">*</span></label>
                    <input type="number" name="target_peserta" value="{{ old('target_peserta') }}" required min="1"
                        class="form-input" placeholder="500">
                </div>
                <div>
                    <label class="form-label">Tanggal Event <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_event" value="{{ old('tanggal_event') }}" required
                        class="form-input">
                </div>
            </div>

            <div>
                <label class="form-label">File TOR (Opsional)</label>
                <input type="file" name="file_tor" accept=".pdf,.doc,.docx"
                    class="w-full text-sm text-gray-600 border border-gray-300 rounded-lg px-3 py-2 file:mr-4 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-sm file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                <p class="text-xs text-gray-400 mt-1">Format: PDF, DOC, DOCX. Maks 10MB.</p>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Buat Event</button>
                <a href="{{ route('client.events.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
