@extends('layouts.app')
@section('title', 'Buat Event Baru')
@section('nav_events', 'active')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('client.events.index') }}" class="w-9 h-9 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 hover:text-gray-600 hover:border-gray-300 transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Buat Event Baru</h1>
            <p class="text-gray-400 text-sm mt-0.5">Isi form berikut untuk mengajukan event lari</p>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('client.events.store') }}" enctype="multipart/form-data" class="space-y-6" id="event-form">
            @csrf

            {{-- Informasi Dasar --}}
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Informasi Event</p>
                <div class="space-y-4">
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
                        <p class="text-xs text-gray-400 mt-1.5">Klasifikasi event secara umum (Fun Run, Marathon, dll.)</p>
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
                </div>
            </div>

            {{-- Kategori Lomba --}}
            <div class="border-t border-gray-100 pt-6">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Kategori Lomba</p>
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 space-y-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <label class="form-label mb-0">Kategori & Kuota <span class="text-red-500">*</span></label>
                            <p class="text-xs text-gray-400 mt-1">Jenis lari yang peserta bisa daftarkan (5K, 10K, dst.)</p>
                        </div>
                        <button type="button" id="add-kategori" class="btn-secondary text-xs py-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah
                        </button>
                    </div>

                    <div id="kategori-rows" class="space-y-2">
                        @php
                            $oldKategori = old('kategori_lomba', [
                                ['nama' => '5K',  'kuota' => ''],
                                ['nama' => '10K', 'kuota' => ''],
                            ]);
                        @endphp
                        @foreach($oldKategori as $i => $kat)
                        <div class="kategori-row flex gap-2 items-center">
                            <div class="flex-1">
                                <input type="text" name="kategori_lomba[{{ $i }}][nama]" value="{{ $kat['nama'] ?? '' }}"
                                    list="kategori-presets" required class="form-input" placeholder="Nama kategori (5K)">
                            </div>
                            <div class="w-32">
                                <input type="number" name="kategori_lomba[{{ $i }}][kuota]" value="{{ $kat['kuota'] ?? '' }}"
                                    required min="1" class="form-input kuota-input" placeholder="Kuota">
                            </div>
                            <button type="button" class="remove-kategori w-8 h-8 flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        @endforeach
                    </div>

                    <datalist id="kategori-presets">
                        @foreach($kategoriPresets as $preset)
                            <option value="{{ $preset }}">
                        @endforeach
                    </datalist>

                    <div class="pt-2 border-t border-gray-200 flex items-center justify-between text-sm">
                        <span class="text-gray-500">Total kuota semua kategori:</span>
                        <span id="total-kuota" class="font-bold text-gray-800">0</span>
                    </div>
                </div>
            </div>

            {{-- File TOR --}}
            <div class="border-t border-gray-100 pt-6">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Dokumen</p>
                <div>
                    <label class="form-label">File TOR <span class="text-gray-400 font-normal">(Opsional)</span></label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-primary-400 transition-colors">
                        <input type="file" name="file_tor" accept=".pdf,.doc,.docx" id="file-tor-input"
                            class="w-full text-sm text-gray-600 cursor-pointer">
                        <p class="text-xs text-gray-400 mt-2">PDF, DOC, DOCX · Maksimal 10MB</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2 border-t border-gray-100">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Buat Event
                </button>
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
        document.querySelectorAll('.kuota-input').forEach(el => total += parseInt(el.value) || 0);
        document.getElementById('total-kuota').textContent = total.toLocaleString('id-ID');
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
        row.className = 'kategori-row flex gap-2 items-center';
        row.innerHTML = `
            <div class="flex-1">
                <input type="text" name="kategori_lomba[${rowIndex}][nama]" list="kategori-presets" required
                    class="form-input" placeholder="Nama kategori">
            </div>
            <div class="w-32">
                <input type="number" name="kategori_lomba[${rowIndex}][kuota]" required min="1"
                    class="form-input kuota-input" placeholder="Kuota">
            </div>
            <button type="button" class="remove-kategori w-8 h-8 flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        `;
        container.appendChild(row);
        bindRemove(row.querySelector('.remove-kategori'));
        row.querySelector('.kuota-input').addEventListener('input', updateTotalKuota);
        row.querySelector('input[type="text"]').focus();
        rowIndex++;
    });
})();
</script>
@endpush
@endsection
