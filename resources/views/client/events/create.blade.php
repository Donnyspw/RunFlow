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
        <form method="POST" action="{{ route('client.events.store') }}" enctype="multipart/form-data" class="space-y-5" id="event-form">
            @csrf

            <div>
                <label class="form-label">Nama Event <span class="text-red-500">*</span></label>
                <input type="text" name="nama_event" value="{{ old('nama_event') }}" required
                    class="form-input" placeholder="Contoh: Jakarta Fun Run 2025">
            </div>

            <div>
                <label class="form-label">Jenis Event <span class="text-red-500">*</span></label>
                <select name="kategori_event" required class="form-input">
                    <option value="">— Pilih jenis event —</option>
                    @foreach($jenisEventOptions as $opt)
                        <option value="{{ $opt }}" @selected(old('kategori_event') === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Klasifikasi event secara umum (Fun Run, Marathon, dll.)</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Target Peserta <span class="text-red-500">*</span></label>
                    <input type="number" name="target_peserta" value="{{ old('target_peserta') }}" required min="1"
                        class="form-input" placeholder="500" id="target-peserta">
                </div>
                <div>
                    <label class="form-label">Tanggal Event <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_event" value="{{ old('tanggal_event') }}" required class="form-input">
                </div>
            </div>

            {{-- Kategori Lomba --}}
            <div class="border border-gray-200 rounded-lg p-4 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <label class="form-label mb-0">Kategori Lomba <span class="text-red-500">*</span></label>
                        <p class="text-xs text-gray-400">Jarik/kategori yang peserta daftar (5K, 10K, dll.) beserta kuota masing-masing</p>
                    </div>
                    <button type="button" id="add-kategori" class="btn-secondary text-xs py-1.5">+ Tambah</button>
                </div>

                <div id="kategori-rows" class="space-y-2">
                    @php
                        $oldKategori = old('kategori_lomba', [
                            ['nama' => '5K', 'kuota' => ''],
                            ['nama' => '10K', 'kuota' => ''],
                        ]);
                    @endphp
                    @foreach($oldKategori as $i => $kat)
                    <div class="kategori-row flex gap-2 items-start">
                        <div class="flex-1">
                            <input type="text" name="kategori_lomba[{{ $i }}][nama]" value="{{ $kat['nama'] ?? '' }}"
                                list="kategori-presets" required class="form-input" placeholder="Nama kategori (5K)">
                        </div>
                        <div class="w-28">
                            <input type="number" name="kategori_lomba[{{ $i }}][kuota]" value="{{ $kat['kuota'] ?? '' }}"
                                required min="1" class="form-input kuota-input" placeholder="Kuota">
                        </div>
                        <button type="button" class="remove-kategori text-red-500 hover:text-red-700 px-2 py-2 text-sm" title="Hapus">✕</button>
                    </div>
                    @endforeach
                </div>

                <datalist id="kategori-presets">
                    @foreach($kategoriPresets as $preset)
                        <option value="{{ $preset }}">
                    @endforeach
                </datalist>

                <p class="text-xs text-gray-500">Total kuota kategori: <span id="total-kuota" class="font-medium">0</span></p>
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

@push('scripts')
<script>
(function () {
    let rowIndex = document.querySelectorAll('.kategori-row').length;
    const container = document.getElementById('kategori-rows');

    function updateTotalKuota() {
        let total = 0;
        document.querySelectorAll('.kuota-input').forEach(el => {
            total += parseInt(el.value) || 0;
        });
        document.getElementById('total-kuota').textContent = total;
    }

    function bindRemove(btn) {
        btn.addEventListener('click', function () {
            if (document.querySelectorAll('.kategori-row').length <= 1) return;
            btn.closest('.kategori-row').remove();
            updateTotalKuota();
        });
    }

    document.querySelectorAll('.remove-kategori').forEach(bindRemove);
    document.querySelectorAll('.kuota-input').forEach(el => el.addEventListener('input', updateTotalKuota));
    updateTotalKuota();

    document.getElementById('add-kategori').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'kategori-row flex gap-2 items-start';
        row.innerHTML = `
            <div class="flex-1">
                <input type="text" name="kategori_lomba[${rowIndex}][nama]" list="kategori-presets" required class="form-input" placeholder="Nama kategori">
            </div>
            <div class="w-28">
                <input type="number" name="kategori_lomba[${rowIndex}][kuota]" required min="1" class="form-input kuota-input" placeholder="Kuota">
            </div>
            <button type="button" class="remove-kategori text-red-500 hover:text-red-700 px-2 py-2 text-sm">✕</button>
        `;
        container.appendChild(row);
        bindRemove(row.querySelector('.remove-kategori'));
        row.querySelector('.kuota-input').addEventListener('input', updateTotalKuota);
        rowIndex++;
    });
})();
</script>
@endpush
@endsection
