@extends('layouts.app')
@section('title', $event->nama_event)
@section('nav_dashboard', 'active')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between flex-wrap gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('eo.dashboard') }}" class="w-9 h-9 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-400 hover:text-gray-600 hover:border-gray-300 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $event->nama_event }}</h1>
                <p class="text-gray-400 text-sm mt-0.5 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    {{ $event->client->name }}
                    <span class="text-gray-300">·</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $event->tanggal_event->format('d M Y') }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" data-drawer-open="drawer-chat-client"
                class="relative inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all shadow-sm hover:shadow">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                Pesan Client
                @if($firstUnreadId)
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 border-2 border-white rounded-full"></span>
                @endif
            </button>

            @if($event->isPending())
                <form method="POST" action="{{ route('eo.events.approve', $event) }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 bg-track-500 hover:bg-track-600 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                        Setujui
                    </button>
                </form>
                <button type="button" onclick="document.getElementById('reject-form') && (document.getElementById('reject-form').dataset.mode = ''); document.getElementById('reject-modal').classList.remove('hidden')"
                    class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                    Tolak
                </button>
            @elseif($event->isRejected())
                <form method="POST" action="{{ route('eo.events.unreject', $event) }}"
                    onsubmit="return confirm('Batalkan penolakan dan aktifkan kembali event ini sebagai In Progress?')">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 bg-track-500 hover:bg-track-600 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                        Batalkan Penolakan
                    </button>
                </form>
                @include('components.status-badge', ['status' => $event->status_event])
            @elseif($event->isInProgress())
                @php $canComplete = $event->canBeCompleted(); @endphp
                <div class="flex flex-col items-end gap-1.5">
                    <form method="POST" action="{{ route('eo.events.update-status', $event) }}" id="eo-status-form" class="flex items-center gap-2 bg-white border border-gray-200 rounded-xl px-3 py-2 shadow-sm">
                        @csrf @method('PATCH')
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <select name="status_event" id="eo-status-select" class="text-sm border-0 focus:outline-none focus:ring-0 bg-transparent font-medium text-gray-700 pr-6 py-0.5">
                            <option value="In Progress" selected>In Progress</option>
                            @foreach($event->allowedTransitions() as $s)
                                <option value="{{ $s }}" @disabled($s === 'Completed' && ! $canComplete)>
                                    {{ $s }}{{ $s === 'Completed' && ! $canComplete ? ' (belum siap)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="alasan_penolakan" id="eo-reject-reason" value="">
                        <button type="submit" class="btn-primary text-xs py-1.5 px-3">Simpan Status Event</button>
                    </form>
                    @if(! $canComplete)
                        <p class="text-xs text-amber-700 max-w-sm text-right">
                            Complete membutuhkan data peserta dan semua progress berstatus Done.
                        </p>
                    @endif
                </div>
            @else
                @include('components.status-badge', ['status' => $event->status_event])
            @endif
        </div>
    </div>

    @if($event->isRejected() && $event->alasan_penolakan)
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <p class="font-semibold">Event ditolak</p>
        <p class="mt-1">{{ $event->alasan_penolakan }}</p>
    </div>
    @endif

    @if($event->review)
    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        <p class="font-semibold">Review Client: {{ $event->review->rating }}/5</p>
        @if($event->review->komentar)
            <p class="mt-1">{{ $event->review->komentar }}</p>
        @endif
    </div>
    @endif

    {{-- Reject Modal (Pending reject + In Progress → Rejected) --}}
    <div id="reject-modal" class="hidden fixed inset-0 z-[80] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40" onclick="document.getElementById('reject-modal').classList.add('hidden')"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Tolak Pengajuan Event</h3>
            <p class="text-sm text-gray-500 mb-4">Alasan penolakan akan dikirim ke Client.</p>
            <form method="POST" action="{{ route('eo.events.reject', $event) }}" id="reject-form" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">Alasan Penolakan <span class="text-red-500">*</span></label>
                    <textarea name="alasan_penolakan" id="reject-modal-reason" rows="4" required minlength="10" maxlength="1000"
                        class="form-input" placeholder="Jelaskan alasan penolakan minimal 10 karakter...">{{ old('alasan_penolakan') }}</textarea>
                    @error('alasan_penolakan')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')" class="btn-secondary text-sm">Batal</button>
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm font-semibold px-4 py-2 rounded-xl">Tolak Event</button>
                </div>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Info Event --}}
            <div class="card">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Informasi Event</h2>
                <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Jenis Event</p>
                        <p class="font-semibold text-gray-800">{{ $event->kategori_event }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Target Peserta</p>
                        <p class="font-semibold text-gray-800">{{ number_format($event->target_peserta) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Peserta Terdaftar</p>
                        <p class="font-semibold text-gray-800">{{ $stats['jumlah_peserta'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Status</p>
                        @include('components.status-badge', ['status' => $event->status_event])
                    </div>
                    @if($event->file_tor)
                    <div class="col-span-2">
                        <p class="text-xs text-gray-400 mb-1">File TOR</p>
                        <a href="{{ route('events.tor.download', $event) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 text-primary-600 hover:text-primary-700 text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Download TOR
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Progress Tahapan --}}
            <div class="card">
                <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Progress Tahapan</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Seret ikon pegangan untuk mengubah urutan</p>
                    </div>
                    <form method="POST" action="{{ route('eo.events.progress.template', $event) }}">
                        @csrf
                        <button type="submit" class="btn-secondary text-xs py-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            Gunakan Template
                        </button>
                    </form>
                </div>

                {{-- Tambah Tahapan --}}
                <form method="POST" action="{{ route('eo.events.progress.store', $event) }}" class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-5 space-y-3">
                    @csrf
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">+ Tambah Tahapan Baru</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <input type="text" name="nama_tahapan" class="form-input" placeholder="Nama tahapan" required>
                        <select name="status_tahapan" class="form-input">
                            <option value="Pending" @selected(old('status_tahapan', 'Pending') === 'Pending')>Pending</option>
                            <option value="In Progress" @selected(old('status_tahapan') === 'In Progress')>In Progress</option>
                            <option value="Done" @selected(old('status_tahapan') === 'Done')>Done</option>
                        </select>
                        <input type="text" name="catatan" class="form-input" placeholder="Catatan (opsional)">
                    </div>
                    <button type="submit" class="btn-primary text-xs py-1.5">Tambah Tahapan</button>
                </form>

                {{-- Progress list --}}
                @if($event->progress->isEmpty())
                    <div class="text-center py-8 text-gray-400">
                        <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <p class="text-sm">Belum ada tahapan. Gunakan template atau tambah manual.</p>
                    </div>
                @else
                    @if($errors->has('nama_tahapan') || $errors->has('status_tahapan'))
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                        @foreach($errors->get('nama_tahapan') as $error)<p>{{ $error }}</p>@endforeach
                        @foreach($errors->get('status_tahapan') as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                    @endif
                    <div class="space-y-2" id="progress-sortable">
                        @foreach($event->progress as $prog)
                        @php
                            $tahapanStatus = $prog->status_tahapan === 'On Progress' ? 'In Progress' : $prog->status_tahapan;
                            $isEditing = (string) old('progress_id') === (string) $prog->id;
                        @endphp
                        <div class="progress-item bg-white border border-gray-200 rounded-xl p-3 hover:border-gray-300 transition-colors" data-id="{{ $prog->id }}">
                            <div class="flex items-center gap-2 flex-wrap">
                                <button type="button" class="drag-handle cursor-grab active:cursor-grabbing text-gray-300 hover:text-gray-500 transition-colors px-1" title="Seret untuk ubah urutan">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 4a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM7 16a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </button>

                                <span class="progress-number w-6 h-6 rounded-full bg-primary-100 text-primary-700 text-xs font-bold flex items-center justify-center">
                                    {{ $loop->iteration }}
                                </span>

                                <form method="POST" action="{{ route('eo.progress.update', $prog) }}" class="flex-1 flex items-center gap-2 flex-wrap">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="progress_id" value="{{ $prog->id }}">
                                    <input type="text" name="nama_tahapan" value="{{ $isEditing ? old('nama_tahapan') : $prog->nama_tahapan }}" class="form-input flex-1 min-w-36 py-1.5 text-sm" required>
                                    <select name="status_tahapan" class="form-input py-1.5 text-sm w-36">
                                        @foreach(['Pending', 'In Progress', 'Done'] as $s)
                                            <option value="{{ $s }}" @selected(($isEditing ? old('status_tahapan', $tahapanStatus) : $tahapanStatus) === $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="catatan" value="{{ $isEditing ? old('catatan', $prog->catatan) : $prog->catatan }}" class="form-input flex-1 min-w-36 py-1.5 text-sm" placeholder="Catatan">
                                    <button type="submit" class="btn-secondary text-xs py-1.5 px-3">Simpan Tahapan</button>
                                </form>

                                <form method="POST" action="{{ route('eo.progress.destroy', $prog) }}" onsubmit="return confirm('Hapus tahapan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <p id="progress-reorder-status" class="text-xs text-gray-400 mt-3 h-4"></p>
                @endif
            </div>

            {{-- Kategori Lomba --}}
            <div class="card">
                <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
                    <h2 class="text-lg font-bold text-gray-900">Kategori Lomba</h2>
                    <div class="flex gap-2">
                        <a href="{{ route('eo.events.peserta', $event) }}" class="btn-secondary text-xs py-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Lihat Peserta
                        </a>
                        <a href="{{ route('eo.events.upload-csv', $event) }}" class="btn-primary text-xs py-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            Upload CSV
                        </a>
                    </div>
                </div>
                @if($event->kategoriLomba->isEmpty())
                    <div class="text-center py-8">
                        <p class="text-gray-400 text-sm">Client belum mendefinisikan kategori lomba.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs text-gray-400 font-semibold uppercase tracking-wider border-b border-gray-100">
                                    <th class="pb-3 pr-4">Kategori</th>
                                    <th class="pb-3 pr-4">Terdaftar</th>
                                    <th class="pb-3 pr-4">Kuota</th>
                                    <th class="pb-3 pr-4">Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategoriStats as $kat)
                                <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                                    <td class="py-3 pr-4 font-semibold text-gray-800">{{ $kat['nama'] }}</td>
                                    <td class="py-3 pr-4 font-medium text-gray-700">{{ $kat['terdaftar'] }}</td>
                                    <td class="py-3 pr-4 text-gray-500">{{ $kat['kuota'] }}</td>
                                    <td class="py-3 pr-4">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 bg-gray-100 rounded-full h-2 max-w-24 overflow-hidden">
                                                <div class="h-2 rounded-full {{ $kat['persen'] >= 90 ? 'bg-red-500' : ($kat['persen'] >= 70 ? 'bg-amber-400' : 'bg-primary-500') }}" style="width: {{ $kat['persen'] }}%"></div>
                                            </div>
                                            <span class="text-xs font-bold {{ $kat['persen'] >= 90 ? 'text-red-600' : 'text-gray-500' }}">{{ $kat['persen'] }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Ringkasan Demografi --}}
            @if($stats['jumlah_peserta'] > 0)
            <div class="card">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Demografi</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-2">Gender</p>
                        <div class="space-y-2">
                            @foreach($stats['gender'] as $g => $c)
                            <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-lg">
                                <span class="text-gray-600">{{ $g === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                <span class="font-bold text-gray-800">{{ $c }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-2">Kategori Lomba</p>
                        <div class="space-y-2">
                            @foreach($kategoriStats as $kat)
                            <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-lg">
                                <span class="text-gray-600">{{ $kat['nama'] }}</span>
                                <span class="font-bold text-gray-800">{{ $kat['terdaftar'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <p class="text-gray-500 text-sm">Belum ada data peserta untuk event ini.</p>
                </div>
                @if($event->kategoriLomba->isNotEmpty())
                <a href="{{ route('eo.events.upload-csv', $event) }}" class="btn-primary text-xs whitespace-nowrap">Upload CSV</a>
                @endif
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            <div class="card">
                <h3 class="font-bold text-gray-900 mb-4">Info Client</h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center text-primary-700 font-bold text-sm flex-shrink-0">
                            {{ strtoupper(substr($event->client->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $event->client->name }}</p>
                            <p class="text-xs text-gray-400">{{ $event->client->email }}</p>
                        </div>
                    </div>
                    @if($event->client->clientProfile)
                    <div class="pt-3 border-t border-gray-100 space-y-2 text-sm">
                        @if($event->client->clientProfile->nama_instansi)
                        <div class="flex items-center gap-2 text-gray-600">
                            <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            {{ $event->client->clientProfile->nama_instansi }}
                        </div>
                        @endif
                        @if($event->client->clientProfile->no_hp)
                        <div class="flex items-center gap-2 text-gray-600">
                            <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ $event->client->clientProfile->no_hp }}
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="card">
                <h3 class="font-bold text-gray-900 mb-3">Statistik Cepat</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Peserta</span>
                        <span class="font-bold text-gray-800">{{ $stats['jumlah_peserta'] }}/{{ number_format($event->target_peserta) }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                        @php $pct = $event->target_peserta > 0 ? min(100, round($stats['jumlah_peserta'] / $event->target_peserta * 100)) : 0; @endphp
                        <div class="h-1.5 rounded-full bg-primary-500" style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Kategori</span>
                        <span class="font-bold text-gray-800">{{ $event->kategoriLomba->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">Progress Done</span>
                        @php
                            $done  = $event->progress->where('status_tahapan', 'Done')->count();
                            $total = $event->progress->count();
                        @endphp
                        <span class="font-bold {{ $done === $total && $total > 0 ? 'text-green-600' : 'text-gray-800' }}">{{ $done }}/{{ $total }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Drawer: Pesan Client --}}
    <x-drawer id="drawer-chat-client" title="Pesan dengan Client" :subtitle="$event->messages->count() . ' pesan'" accent="primary">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
        </x-slot:icon>
        @include('eo.events.partials.chat-panel')
    </x-drawer>
</div>

@push('scripts')
<script>
// ── Status form: require reason when rejecting from In Progress ─────────
(function () {
    const form = document.getElementById('eo-status-form');
    const select = document.getElementById('eo-status-select');
    const reasonInput = document.getElementById('eo-reject-reason');
    const modal = document.getElementById('reject-modal');
    const modalReason = document.getElementById('reject-modal-reason');
    const rejectForm = document.getElementById('reject-form');

    if (!form || !select) return;

    form.addEventListener('submit', function (e) {
        if (select.value !== 'Rejected') {
            if (reasonInput) reasonInput.value = '';
            return;
        }

        e.preventDefault();
        if (modal) {
            if (rejectForm) {
                rejectForm.dataset.mode = 'status-update';
            }
            modal.classList.remove('hidden');
            modalReason?.focus();
        }
    });

    if (rejectForm) {
        rejectForm.addEventListener('submit', function (e) {
            if (rejectForm.dataset.mode !== 'status-update') return;

            e.preventDefault();
            const reason = (modalReason?.value || '').trim();
            if (reason.length < 10) {
                modalReason?.setCustomValidity('Alasan penolakan minimal 10 karakter.');
                modalReason?.reportValidity();
                return;
            }
            modalReason?.setCustomValidity('');
            if (reasonInput) reasonInput.value = reason;
            select.value = 'Rejected';
            rejectForm.dataset.mode = '';
            modal?.classList.add('hidden');
            form.submit();
        });
    }
})();
</script>
<script>
// ── Drawer open/close ───────────────────────────────────────────────────
(function () {
    function openDrawer(id) {
        const root = document.getElementById(id);
        if (!root) return;
        root.classList.remove('hidden');
        requestAnimationFrame(() => {
            root.querySelector('.drawer-panel')?.classList.remove('translate-x-full');
        });
        document.body.style.overflow = 'hidden';
        if (id === 'drawer-chat-client') {
            setTimeout(() => document.getElementById('eo-msg-input')?.focus(), 250);
        }
    }

    function closeDrawer(id) {
        const root = document.getElementById(id);
        if (!root) return;
        root.querySelector('.drawer-panel')?.classList.add('translate-x-full');
        setTimeout(() => {
            root.classList.add('hidden');
            if (!document.querySelector('.drawer-root:not(.hidden)')) {
                document.body.style.overflow = '';
            }
        }, 200);
    }

    window.openDrawer = openDrawer;
    window.closeDrawer = closeDrawer;

    document.addEventListener('click', function (e) {
        const openBtn = e.target.closest('[data-drawer-open]');
        if (openBtn) {
            e.preventDefault();
            openDrawer(openBtn.dataset.drawerOpen);
            return;
        }
        const closeBtn = e.target.closest('[data-drawer-close]');
        if (closeBtn) {
            e.preventDefault();
            closeDrawer(closeBtn.dataset.drawerClose);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('.drawer-root:not(.hidden)').forEach(el => closeDrawer(el.id));
    });

    @if($firstUnreadId || request('open') === 'chat')
    document.addEventListener('DOMContentLoaded', function () {
        openDrawer('drawer-chat-client');
    });
    @endif
})();
</script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list   = document.getElementById('progress-sortable');
    const status = document.getElementById('progress-reorder-status');
    if (!list || typeof Sortable === 'undefined') return;

    function refreshNumbers() {
        list.querySelectorAll('.progress-item').forEach((item, i) => {
            const n = item.querySelector('.progress-number');
            if (n) n.textContent = i + 1;
        });
    }

    function saveOrder() {
        const order = Array.from(list.querySelectorAll('.progress-item')).map(el => el.dataset.id);
        if (status) status.textContent = 'Menyimpan urutan...';
        fetch("{{ route('eo.events.progress.reorder', $event) }}", {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ order })
        })
        .then(r => { if (!r.ok) throw new Error(); return r.json(); })
        .then(() => { if (status) status.textContent = 'Urutan tersimpan.'; })
        .catch(() => { if (status) status.textContent = 'Gagal menyimpan urutan. Coba muat ulang halaman.'; });
    }

    new Sortable(list, {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'bg-primary-50',
        onEnd: function () { refreshNumbers(); saveOrder(); }
    });
});
</script>

<script>
// ── AJAX Chat Real-time (EO) ────────────────────────────────────────────
(function () {
    const msgBody  = document.getElementById('eo-msg-chat-body');
    const msgForm  = document.getElementById('eo-msg-form');
    const msgInput = document.getElementById('eo-msg-input');
    const msgBtn   = document.getElementById('eo-msg-btn');
    const msgFile  = document.getElementById('eo-msg-file');
    const fileBtn  = document.getElementById('eo-msg-file-btn');
    const filePreview = document.getElementById('eo-msg-file-preview');
    const fileName = document.getElementById('eo-msg-file-name');
    const fileRemove = document.getElementById('eo-msg-file-remove');
    const errorText = document.getElementById('eo-msg-error');

    if (!msgBody || !msgForm) return;

    const fetchUrl  = '{{ route("eo.messages.fetch", $event) }}';
    const storeUrl  = '{{ route("eo.messages.store", $event) }}';
    const destroyUrlTemplate = '{{ route("eo.messages.destroy", ["event" => $event, "message" => "__ID__"]) }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                    || '{{ csrf_token() }}';

    let lastId = {{ $event->messages->last()?->id ?? 0 }};
    let since = new Date().toISOString();

    function isAtBottom() {
        return msgBody.scrollHeight - msgBody.scrollTop - msgBody.clientHeight < 60;
    }

    function scrollToBottom() {
        msgBody.scrollTop = msgBody.scrollHeight;
    }

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = value ?? '';
        return element.innerHTML;
    }

    function formatBytes(bytes) {
        if (!bytes) return '0 KB';
        return bytes < 1048576
            ? `${(bytes / 1024).toFixed(1)} KB`
            : `${(bytes / 1048576).toFixed(1)} MB`;
    }

    function attachmentMarkup(msg) {
        if (!msg.attachment_url) return '';

        const url = escapeHtml(msg.attachment_url);
        const name = escapeHtml(msg.attachment_name || 'Lampiran');
        const margin = msg.isi_pesan ? 'mb-2' : '';

        if (msg.attachment_is_image) {
            return `<a href="${url}" target="_blank" rel="noopener" class="block ${margin}">
                <img src="${url}" alt="${name}" class="max-w-full max-h-64 rounded-xl object-contain bg-black/5">
            </a>`;
        }

        const fileBackground = msg.is_me ? 'bg-white/15' : 'bg-gray-100';
        return `<a href="${url}" class="block ${margin}">
            <span class="flex items-center gap-2 rounded-xl px-3 py-2 ${fileBackground}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.2 7.8l-6.4 6.4a2 2 0 102.8 2.8l7.1-7.1a4 4 0 10-5.7-5.7L5.9 11.3a6 6 0 108.5 8.5l5.7-5.7"/>
                </svg>
                <span class="min-w-0">
                    <span class="block truncate font-semibold">${name}</span>
                    <span class="block text-xs opacity-75">${formatBytes(msg.attachment_size)}</span>
                </span>
            </span>
        </a>`;
    }

    function bubbleClasses(msg) {
        if (msg.is_deleted) {
            return msg.is_me
                ? 'msg-bubble px-4 py-3 text-sm leading-relaxed shadow-sm break-words bg-primary-600/70 text-white/80 italic rounded-2xl rounded-br-sm'
                : 'msg-bubble px-4 py-3 text-sm leading-relaxed shadow-sm break-words bg-white text-gray-400 italic rounded-2xl rounded-bl-sm border border-gray-200';
        }

        return msg.is_me
            ? 'msg-bubble px-4 py-3 text-sm leading-relaxed shadow-sm break-words bg-primary-600 text-white rounded-2xl rounded-br-sm'
            : 'msg-bubble px-4 py-3 text-sm leading-relaxed shadow-sm break-words bg-white text-gray-800 rounded-2xl rounded-bl-sm border border-gray-200';
    }

    function bubbleBody(msg) {
        if (msg.is_deleted) {
            return '<div>Pesan dihapus</div>';
        }

        const messageText = msg.isi_pesan
            ? `<div>${escapeHtml(msg.isi_pesan)}</div>`
            : '';

        return `${attachmentMarkup(msg)}${messageText}`;
    }

    function deleteButton(msg) {
        if (!msg.is_me || msg.is_deleted) return '';
        return `<button type="button" class="msg-delete-btn text-[11px] text-gray-400 hover:text-red-500 px-1 transition-colors" data-msg-id="${msg.id}">Hapus</button>`;
    }

    function buildBubble(msg) {
        const wrapper = document.createElement('div');
        wrapper.className = 'flex items-end gap-2 ' + (msg.is_me ? 'flex-row-reverse' : '');
        wrapper.dataset.msgId = msg.id;

        const senderName = escapeHtml(msg.pengirim_name);
        const avatarChar = escapeHtml(msg.pengirim_name.charAt(0).toUpperCase());
        const avatarColor = msg.is_me ? 'bg-primary-600' : 'bg-slate-500';

        wrapper.innerHTML = `
            <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center text-white text-xs font-bold shadow-sm ${avatarColor}">
                ${avatarChar}
            </div>
            <div class="min-w-0 max-w-[75%] space-y-1">
                <p class="text-xs text-gray-400 ${msg.is_me ? 'text-right' : ''} px-1">
                    ${msg.is_me ? 'Saya' : senderName} · ${escapeHtml(msg.time)}
                </p>
                <div class="${bubbleClasses(msg)}">
                    ${bubbleBody(msg)}
                </div>
                ${deleteButton(msg)}
            </div>`;

        return wrapper;
    }

    function markBubbleDeleted(wrapper, msg) {
        const bubble = wrapper.querySelector('.msg-bubble');
        if (bubble) {
            bubble.className = bubbleClasses(msg);
            bubble.innerHTML = bubbleBody(msg);
        }
        wrapper.querySelector('.msg-delete-btn')?.remove();
    }

    function upsertMessages(messages) {
        if (!messages.length) return;
        const empty = document.getElementById('eo-empty-msg');
        if (empty) empty.remove();

        const shouldScroll = isAtBottom();
        messages.forEach(msg => {
            const existing = msgBody.querySelector(`[data-msg-id="${msg.id}"]`);
            if (existing) {
                if (msg.is_deleted) {
                    markBubbleDeleted(existing, msg);
                }
                return;
            }

            if (msg.id <= lastId && !msg.is_deleted) return;
            msgBody.appendChild(buildBubble(msg));
            lastId = Math.max(lastId, msg.id);
        });
        if (shouldScroll) scrollToBottom();
    }

    async function poll() {
        try {
            const res = await fetch(`${fetchUrl}?after_id=${lastId}&since=${encodeURIComponent(since)}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) return;
            const data = await res.json();
            since = new Date().toISOString();
            upsertMessages(data);
        } catch (_) {}
    }

    const firstUnread = document.getElementById('eo-msg-first-unread');
    if (firstUnread) {
        firstUnread.scrollIntoView({ block: 'start' });
        firstUnread.style.transition = 'background 1s ease';
        firstUnread.style.background = 'rgba(239,68,68,0.08)';
        firstUnread.style.borderRadius = '12px';
        setTimeout(() => { firstUnread.style.background = ''; }, 2500);
    } else {
        scrollToBottom();
    }

    setInterval(poll, 3000);

    function showError(message) {
        errorText.textContent = message;
        errorText.classList.toggle('hidden', !message);
    }

    function clearFile() {
        msgFile.value = '';
        fileName.textContent = '';
        filePreview.classList.add('hidden');
        filePreview.classList.remove('flex');
    }

    fileBtn.addEventListener('click', () => msgFile.click());
    fileRemove.addEventListener('click', clearFile);
    msgFile.addEventListener('change', function () {
        const file = msgFile.files[0];
        showError('');
        if (!file) {
            clearFile();
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            clearFile();
            showError('Ukuran lampiran maksimal 10 MB.');
            return;
        }
        fileName.textContent = `${file.name} (${formatBytes(file.size)})`;
        filePreview.classList.remove('hidden');
        filePreview.classList.add('flex');
    });

    msgInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            msgForm.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
        }
    });

    msgBody.addEventListener('click', async function (e) {
        const btn = e.target.closest('.msg-delete-btn');
        if (!btn) return;

        const messageId = btn.dataset.msgId;
        if (!messageId || !confirm('Hapus pesan ini untuk semua orang?')) return;

        btn.disabled = true;
        try {
            const res = await fetch(destroyUrlTemplate.replace('__ID__', messageId), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (res.ok) {
                const msg = await res.json();
                upsertMessages([msg]);
            } else {
                showError('Pesan gagal dihapus. Silakan coba lagi.');
                btn.disabled = false;
            }
        } catch (_) {
            showError('Koneksi bermasalah. Silakan coba lagi.');
            btn.disabled = false;
        }
    });

    msgForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const text = msgInput.value.trim();
        const file = msgFile.files[0];
        if (!text && !file) return;

        msgInput.disabled = true;
        msgFile.disabled  = true;
        fileBtn.disabled  = true;
        msgBtn.disabled   = true;
        showError('');

        try {
            const formData = new FormData();
            if (text) formData.append('isi_pesan', text);
            if (file) formData.append('attachment', file);

            const res = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            if (res.ok) {
                const msg = await res.json();
                upsertMessages([msg]);
                msgInput.value = '';
                msgInput.style.height = 'auto';
                clearFile();
            } else if (res.status === 422) {
                const data = await res.json();
                showError(Object.values(data.errors || {}).flat()[0] || 'Lampiran tidak valid.');
            } else {
                showError('Pesan gagal dikirim. Silakan coba lagi.');
            }
        } catch (_) {
            showError('Koneksi bermasalah. Silakan coba lagi.');
        }

        msgInput.disabled = false;
        msgFile.disabled  = false;
        fileBtn.disabled  = false;
        msgBtn.disabled   = false;
        msgInput.focus();
    });
})();
</script>
@endpush
@endsection
