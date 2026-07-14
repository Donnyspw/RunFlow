@extends('layouts.app')
@section('title', 'Buat Event Baru')
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">

    {{-- Header Banner --}}
    <div class="rounded-2xl bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-5 flex items-center justify-between flex-wrap gap-4 shadow-sm">
        <div class="flex items-center gap-3">
            <a href="{{ route('client.dashboard') }}"
               class="w-9 h-9 bg-white/20 hover:bg-white/30 rounded-xl flex items-center justify-center text-white transition-all flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-xl font-extrabold text-white">Buat Event Baru</h1>
                <p class="text-primary-100 text-sm mt-0.5">Isi form untuk mengajukan event lari ke EO</p>
            </div>
        </div>
        <div class="hidden sm:flex items-center gap-2 text-primary-100 text-xs">
            <span class="w-2 h-2 bg-white/60 rounded-full"></span>
            Status awal: <span class="font-semibold text-white">Pending</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form utama --}}
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('client.events.store') }}" enctype="multipart/form-data" id="event-form">
                @csrf
                <div class="space-y-6">

                    {{-- Section: Informasi Event --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-bold text-gray-900">Informasi Event</h2>
                                <p class="text-xs text-gray-400">Detail dasar event lari Anda</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="form-label">Nama Event <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <input type="text" name="nama_event" value="{{ old('nama_event') }}" required
                                        class="form-input pl-9" placeholder="Contoh: Jakarta Fun Run 2025" id="input-nama-event">
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Jenis Event <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <select name="kategori_event" required class="form-input pl-9 appearance-none" id="input-kategori-event">
                                        <option value="">— Pilih jenis event —</option>
                                        @foreach($jenisEventOptions as $opt)
                                            <option value="{{ $opt }}" @selected(old('kategori_event') === $opt)>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                <p class="text-xs text-gray-400 mt-1.5">Klasifikasi event secara umum (Fun Run, Marathon, dll.)</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="form-label">Target Peserta <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <input type="number" name="target_peserta" value="{{ old('target_peserta') }}" required min="1"
                                            class="form-input pl-9" placeholder="500" id="target-peserta">
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">Tanggal Event <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <input type="date" name="tanggal_event" value="{{ old('tanggal_event') }}" required
                                            min="{{ date('Y-m-d') }}"
                                            class="form-input pl-9" id="input-tanggal-event">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: Kategori Lomba --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
                        <div class="flex items-start justify-between gap-3 mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-purple-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-gray-900">Kategori Lomba</h2>
                                    <p class="text-xs text-gray-400">Jenis lari yang peserta bisa daftarkan (5K, 10K, dst.)</p>
                                </div>
                            </div>
                            <button type="button" id="add-kategori"
                                class="inline-flex items-center gap-1.5 bg-white hover:bg-purple-50 text-purple-700 border border-purple-200 text-xs font-semibold px-3 py-1.5 rounded-xl transition-all shadow-sm flex-shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Tambah
                            </button>
                        </div>

                        <div id="kategori-rows" class="space-y-3">
                            @php
                                $oldKategori = old('kategori_lomba', [
                                    ['nama' => '5K',  'kuota' => ''],
                                    ['nama' => '10K', 'kuota' => ''],
                                ]);
                            @endphp
                            @foreach($oldKategori as $i => $kat)
                            <div class="kategori-row grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_7rem_auto] gap-3 items-end p-3 bg-gray-50 border border-gray-200 rounded-xl hover:border-primary-200 transition-colors">
                                <div class="min-w-0">
                                    <label class="text-xs text-gray-400 mb-1 block">Nama Kategori</label>
                                    <input type="text" name="kategori_lomba[{{ $i }}][nama]" value="{{ $kat['nama'] ?? '' }}"
                                        list="kategori-presets" required class="form-input" placeholder="Contoh: 5K">
                                </div>
                                <div class="min-w-0 overflow-hidden">
                                    <label class="text-xs text-gray-400 mb-1 block">Kuota</label>
                                    <input type="number" name="kategori_lomba[{{ $i }}][kuota]" value="{{ $kat['kuota'] ?? '' }}"
                                        required min="1" class="form-input kuota-input" placeholder="100">
                                </div>
                                <button type="button" class="remove-kategori self-end sm:self-center w-8 h-8 flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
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

                        <div class="mt-4 flex flex-col sm:flex-row gap-3">
                            <div class="flex-1 flex items-center justify-between p-3 bg-primary-50 border border-primary-100 rounded-xl">
                                <span class="text-sm text-primary-700 font-medium">Total kuota kategori</span>
                                <span id="total-kuota" class="text-lg font-extrabold text-primary-700">0</span>
                            </div>
                            <div id="kuota-match-indicator" class="hidden items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium"></div>
                        </div>
                    </div>

                    {{-- Section: Dokumen --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-9 h-9 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-bold text-gray-900">Dokumen</h2>
                                <p class="text-xs text-gray-400">Lampirkan Terms of Reference jika tersedia</p>
                            </div>
                        </div>

                        <label for="file-tor-input"
                            class="group flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-8 cursor-pointer hover:border-primary-400 hover:bg-primary-50/30 transition-all"
                            id="file-drop-zone">
                            <div class="w-12 h-12 bg-gray-100 group-hover:bg-primary-100 rounded-2xl flex items-center justify-center mb-3 transition-colors">
                                <svg class="w-6 h-6 text-gray-400 group-hover:text-primary-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-gray-700">Klik atau seret file ke sini</p>
                            <p class="text-xs text-gray-400 mt-1">PDF, DOC, DOCX · Maksimal 10MB</p>
                            <input type="file" name="file_tor" accept=".pdf,.doc,.docx" id="file-tor-input" class="hidden">
                            <p id="file-name" class="text-xs text-primary-600 font-medium mt-3 hidden"></p>
                        </label>
                    </div>

                    {{-- Action Bar --}}
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm px-6 py-4 flex gap-3 justify-end flex-wrap">
                        <a href="{{ route('client.dashboard') }}" class="btn-secondary rounded-xl">Batal</a>
                        <button type="submit" class="btn-primary rounded-xl shadow-sm hover:shadow inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Buat Event
                        </button>
                    </div>

                </div>
            </form>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">

            {{-- Ringkasan Preview --}}
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Ringkasan
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <p class="text-xs text-gray-400 mb-0.5">Nama Event</p>
                        <p id="preview-nama" class="font-semibold text-gray-800 truncate">—</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <p class="text-xs text-gray-400 mb-0.5">Jenis Event</p>
                        <p id="preview-jenis" class="font-semibold text-gray-800">—</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                            <p class="text-xs text-gray-400 mb-0.5">Tanggal</p>
                            <p id="preview-tanggal" class="font-semibold text-gray-800 text-xs">—</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                            <p class="text-xs text-gray-400 mb-0.5">Target</p>
                            <p id="preview-target" class="font-semibold text-gray-800 text-xs">—</p>
                        </div>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <p class="text-xs text-gray-400 mb-0.5">Kategori Lomba</p>
                        <p id="preview-kategori-count" class="font-semibold text-gray-800">2 kategori</p>
                    </div>
                </div>
            </div>

            {{-- Tips --}}
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Tips
                </h3>
                <ul class="space-y-2.5 text-xs text-gray-500">
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-400 rounded-full mt-1.5 flex-shrink-0"></span>
                        Pastikan total kuota kategori mendekati target peserta
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-400 rounded-full mt-1.5 flex-shrink-0"></span>
                        Gunakan nama kategori yang familiar (5K, 10K, 21K)
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-400 rounded-full mt-1.5 flex-shrink-0"></span>
                        Event akan ditinjau EO dengan status <span class="font-semibold text-amber-600">Pending</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 bg-primary-400 rounded-full mt-1.5 flex-shrink-0"></span>
                        File TOR membantu EO memahami kebutuhan event Anda
                    </li>
                </ul>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    let rowIndex = document.querySelectorAll('.kategori-row').length;
    const container = document.getElementById('kategori-rows');

    const KATEGORI_ROW_HTML = (idx) => `
        <div class="min-w-0">
            <label class="text-xs text-gray-400 mb-1 block">Nama Kategori</label>
            <input type="text" name="kategori_lomba[${idx}][nama]" list="kategori-presets" required
                class="form-input" placeholder="Contoh: 5K">
        </div>
        <div class="min-w-0 overflow-hidden">
            <label class="text-xs text-gray-400 mb-1 block">Kuota</label>
            <input type="number" name="kategori_lomba[${idx}][kuota]" required min="1"
                class="form-input kuota-input" placeholder="100">
        </div>
        <button type="button" class="remove-kategori self-end sm:self-center w-8 h-8 flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    `;

    function updateTotalKuota() {
        let total = 0;
        document.querySelectorAll('.kuota-input').forEach(el => total += parseInt(el.value) || 0);
        document.getElementById('total-kuota').textContent = total.toLocaleString('id-ID');
        updateKuotaMatch(total);
        updatePreview();
    }

    function updateKuotaMatch(total) {
        const target = parseInt(document.getElementById('target-peserta').value) || 0;
        const indicator = document.getElementById('kuota-match-indicator');
        if (!target || !total) {
            indicator.classList.add('hidden');
            indicator.classList.remove('flex');
            return;
        }
        indicator.classList.remove('hidden');
        indicator.classList.add('flex');
        if (total === target) {
            indicator.className = 'flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium bg-green-50 text-green-700 border border-green-100';
            indicator.innerHTML = '<svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg> Kuota sesuai target';
        } else if (Math.abs(total - target) / target <= 0.1) {
            indicator.className = 'flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100';
            indicator.innerHTML = '<svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg> Hampir sesuai (±10%)';
        } else {
            indicator.className = 'flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium bg-red-50 text-red-600 border border-red-100';
            indicator.innerHTML = '<svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg> Kuota beda ' + Math.abs(total - target).toLocaleString('id-ID') + ' dari target';
        }
    }

    function updatePreview() {
        const nama = document.getElementById('input-nama-event').value;
        const jenis = document.getElementById('input-kategori-event');
        const tanggal = document.getElementById('input-tanggal-event').value;
        const target = document.getElementById('target-peserta').value;
        const kategoriCount = document.querySelectorAll('.kategori-row').length;

        document.getElementById('preview-nama').textContent = nama || '—';
        document.getElementById('preview-jenis').textContent = jenis.value || '—';

        if (tanggal) {
            const d = new Date(tanggal + 'T00:00:00');
            document.getElementById('preview-tanggal').textContent = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        } else {
            document.getElementById('preview-tanggal').textContent = '—';
        }

        document.getElementById('preview-target').textContent = target ? parseInt(target).toLocaleString('id-ID') + ' orang' : '—';
        document.getElementById('preview-kategori-count').textContent = kategoriCount + ' kategori';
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
    document.getElementById('target-peserta').addEventListener('input', updateTotalKuota);
    ['input-nama-event', 'input-kategori-event', 'input-tanggal-event'].forEach(id => {
        document.getElementById(id).addEventListener('input', updatePreview);
        document.getElementById(id).addEventListener('change', updatePreview);
    });

    updateTotalKuota();
    updatePreview();

    document.getElementById('add-kategori').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'kategori-row grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_7rem_auto] gap-3 items-end p-3 bg-gray-50 border border-gray-200 rounded-xl hover:border-primary-200 transition-colors';
        row.innerHTML = KATEGORI_ROW_HTML(rowIndex);
        container.appendChild(row);
        bindRemove(row.querySelector('.remove-kategori'));
        row.querySelector('.kuota-input').addEventListener('input', updateTotalKuota);
        row.querySelector('input[type="text"]').focus();
        rowIndex++;
        updatePreview();
    });

    // File upload
    const fileInput = document.getElementById('file-tor-input');
    const fileName = document.getElementById('file-name');
    const dropZone = document.getElementById('file-drop-zone');

    fileInput.addEventListener('change', function () {
        if (this.files.length > 0) {
            fileName.textContent = this.files[0].name;
            fileName.classList.remove('hidden');
            dropZone.classList.add('border-primary-400', 'bg-primary-50/30');
        } else {
            fileName.classList.add('hidden');
            dropZone.classList.remove('border-primary-400', 'bg-primary-50/30');
        }
    });

    dropZone.addEventListener('dragover', function (e) {
        e.preventDefault();
        this.classList.add('border-primary-400', 'bg-primary-50/30');
    });
    dropZone.addEventListener('dragleave', function () {
        if (!fileInput.files.length) {
            this.classList.remove('border-primary-400', 'bg-primary-50/30');
        }
    });
    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });
})();
</script>
@endpush
@endsection
