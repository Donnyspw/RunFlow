@extends('layouts.app')
@section('title', $event->nama_event)
@section('nav_events', 'active')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-start justify-between flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('eo.manage-events') }}" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $event->nama_event }}</h1>
                <p class="text-gray-500 text-sm">{{ $event->client->name }} • {{ $event->tanggal_event->format('d M Y') }}</p>
            </div>
        </div>

        {{-- Update status --}}
        <form method="POST" action="{{ route('eo.events.update-status', $event) }}" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <select name="status_event" class="form-input text-sm py-1.5">
                @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                    <option value="{{ $s }}" @selected($event->status_event === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary py-1.5">Simpan</button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Info --}}
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">Informasi Event</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><p class="text-gray-400">Jenis Event</p><p class="font-medium">{{ $event->kategori_event }}</p></div>
                    <div><p class="text-gray-400">Target Peserta</p><p class="font-medium">{{ number_format($event->target_peserta) }}</p></div>
                    <div><p class="text-gray-400">Peserta Terdaftar</p><p class="font-medium">{{ $stats['jumlah_peserta'] }}</p></div>
                    <div><p class="text-gray-400">Status</p>@include('components.status-badge', ['status' => $event->status_event])</div>
                    @if($event->file_tor)
                    <div><p class="text-gray-400">File TOR</p><a href="{{ Storage::url($event->file_tor) }}" target="_blank" class="text-primary-600 hover:underline text-sm">Download</a></div>
                    @endif
                </div>
            </div>

            {{-- Progress --}}
            <div class="card">
                <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
                    <div>
                        <h2 class="text-lg font-semibold">Progress Tahapan</h2>
                        <p class="text-xs text-gray-400 mt-1">Geser ikon pegangan untuk mengubah urutan tahapan.</p>
                    </div>
                    <form method="POST" action="{{ route('eo.events.progress.template', $event) }}">
                        @csrf
                        <button type="submit" class="btn-secondary text-xs py-1.5">Gunakan Template Progress</button>
                    </form>
                </div>

                {{-- Add progress form --}}
                <form method="POST" action="{{ route('eo.events.progress.store', $event) }}" class="bg-gray-50 rounded-lg p-4 mb-4 space-y-3">
                    @csrf
                    <p class="text-sm font-medium text-gray-700">+ Tambah Tahapan Baru</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <input type="text" name="nama_tahapan" class="form-input" placeholder="Nama tahapan" required>
                        <select name="status_tahapan" class="form-input">
                            <option value="Pending">Pending</option>
                            <option value="On Progress">On Progress</option>
                            <option value="Done">Done</option>
                        </select>
                        <input type="text" name="catatan" class="form-input" placeholder="Catatan (opsional)">
                    </div>
                    <button type="submit" class="btn-primary text-xs">Tambah Tahapan</button>
                </form>

                {{-- Progress list --}}
                @if($event->progress->isEmpty())
                    <div class="text-center py-6">
                        <p class="text-gray-400 text-sm mb-3">Belum ada tahapan progress.</p>
                        <p class="text-xs text-gray-400">Gunakan template bawaan atau tambah tahapan manual.</p>
                    </div>
                @else
                    <div class="space-y-3" id="progress-sortable">
                        @foreach($event->progress as $prog)
                        <div class="progress-item border border-gray-200 rounded-lg p-3 bg-white" data-id="{{ $prog->id }}">
                            <div class="flex items-center gap-3 flex-wrap">
                                <button type="button" class="drag-handle cursor-grab active:cursor-grabbing text-gray-400 hover:text-gray-600 px-1" title="Drag untuk ubah urutan">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M7 4a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0zM7 16a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </button>

                                <span class="progress-number w-7 h-7 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold flex items-center justify-center">
                                    {{ $loop->iteration }}
                                </span>

                                <form method="POST" action="{{ route('eo.progress.update', $prog) }}" class="flex-1 flex items-center gap-3 flex-wrap">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="nama_tahapan" value="{{ $prog->nama_tahapan }}" class="form-input flex-1 min-w-40 text-sm py-1.5">
                                    <select name="status_tahapan" class="form-input text-sm py-1.5 w-36">
                                        @foreach(['Pending', 'On Progress', 'Done'] as $s)
                                            <option value="{{ $s }}" @selected($prog->status_tahapan === $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="catatan" value="{{ $prog->catatan }}" class="form-input flex-1 min-w-40 text-sm py-1.5" placeholder="Catatan">
                                    <button type="submit" class="text-xs btn-secondary py-1.5">Simpan</button>
                                </form>

                                <form method="POST" action="{{ route('eo.progress.destroy', $prog) }}" onsubmit="return confirm('Hapus tahapan {{ $prog->nama_tahapan }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-medium px-2 py-1.5">Hapus</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <p id="progress-reorder-status" class="text-xs text-gray-400 mt-3"></p>
                @endif
            </div>

            {{-- Kategori Lomba (read-only dari Client) --}}
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold">Kategori Lomba</h2>
                    <div class="flex gap-2">
                        <a href="{{ route('eo.events.peserta', $event) }}" class="btn-secondary text-xs py-1.5">Lihat Peserta</a>
                        <a href="{{ route('eo.events.upload-csv', $event) }}" class="btn-primary text-xs py-1.5">Upload CSV</a>
                    </div>
                </div>
                @if($event->kategoriLomba->isEmpty())
                    <p class="text-gray-400 text-sm">Client belum mendefinisikan kategori lomba.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs text-gray-500 uppercase border-b">
                                    <th class="pb-2 pr-4">Kategori</th>
                                    <th class="pb-2 pr-4">Terdaftar</th>
                                    <th class="pb-2 pr-4">Kuota</th>
                                    <th class="pb-2 pr-4">Progress</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($kategoriStats as $kat)
                                <tr>
                                    <td class="py-2 pr-4 font-medium">{{ $kat['nama'] }}</td>
                                    <td class="py-2 pr-4">{{ $kat['terdaftar'] }}</td>
                                    <td class="py-2 pr-4">{{ $kat['kuota'] }}</td>
                                    <td class="py-2 pr-4">
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1 bg-gray-100 rounded-full h-2 max-w-[120px]">
                                                <div class="h-2 rounded-full bg-primary-600" style="width: {{ $kat['persen'] }}%"></div>
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $kat['persen'] }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Peserta stats --}}
            @if($stats['jumlah_peserta'] > 0)
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold">Ringkasan Demografi</h2>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-400 mb-2">Gender</p>
                        @foreach($stats['gender'] as $g => $c)
                            <div class="flex justify-between mb-1"><span>{{ $g === 'L' ? 'Laki-laki' : 'Perempuan' }}</span><span class="font-medium">{{ $c }}</span></div>
                        @endforeach
                    </div>
                    <div>
                        <p class="text-gray-400 mb-2">Kategori Lomba</p>
                        @foreach($kategoriStats as $kat)
                            <div class="flex justify-between mb-1"><span>{{ $kat['nama'] }}</span><span class="font-medium">{{ $kat['terdaftar'] }}</span></div>
                        @endforeach
                    </div>
                </div>
            </div>
            @else
            <div class="card flex items-center justify-between">
                <p class="text-gray-500 text-sm">Belum ada data peserta untuk event ini.</p>
                @if($event->kategoriLomba->isNotEmpty())
                <a href="{{ route('eo.events.upload-csv', $event) }}" class="btn-primary text-xs">Upload CSV Peserta</a>
                @endif
            </div>
            @endif

            {{-- Pesan --}}
            <div class="card">
                <h2 class="text-lg font-semibold mb-4">Pesan dengan Client</h2>

                <div class="space-y-3 max-h-72 overflow-y-auto mb-4">
                    @forelse($event->messages as $msg)
                    <div class="flex gap-3 {{ $msg->id_pengirim === auth()->id() ? 'flex-row-reverse' : '' }}">
                        <div class="w-8 h-8 rounded-full bg-{{ $msg->pengirim->isEO() ? 'orange' : 'blue' }}-500 flex-shrink-0 flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
                        </div>
                        <div class="max-w-xs">
                            <div class="text-xs text-gray-400 mb-1 {{ $msg->id_pengirim === auth()->id() ? 'text-right' : '' }}">
                                {{ $msg->pengirim->name }} • {{ $msg->created_at->diffForHumans() }}
                            </div>
                            <div class="p-3 rounded-2xl text-sm {{ $msg->id_pengirim === auth()->id() ? 'bg-orange-500 text-white rounded-tr-sm' : 'bg-gray-100 rounded-tl-sm' }}">
                                {{ $msg->isi_pesan }}
                            </div>
                        </div>
                    </div>
                    @empty
                        <p class="text-gray-400 text-sm text-center py-4">Belum ada pesan.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('eo.messages.store', $event) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="isi_pesan" class="form-input flex-1" placeholder="Balas pesan client..." required>
                    <button type="submit" class="btn-primary whitespace-nowrap">Kirim</button>
                </form>
            </div>
        </div>

        {{-- Right sidebar --}}
        <div class="space-y-4">
            <div class="card text-sm space-y-2">
                <h3 class="font-semibold">Info Client</h3>
                <p class="text-gray-600">{{ $event->client->name }}</p>
                <p class="text-gray-400">{{ $event->client->email }}</p>
                @if($event->client->clientProfile)
                    <p class="text-gray-600">{{ $event->client->clientProfile->nama_instansi }}</p>
                    <p class="text-gray-400">{{ $event->client->clientProfile->no_hp }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('progress-sortable');
    const status = document.getElementById('progress-reorder-status');

    if (!list || typeof Sortable === 'undefined') {
        return;
    }

    function refreshNumbers() {
        list.querySelectorAll('.progress-item').forEach((item, index) => {
            const number = item.querySelector('.progress-number');
            if (number) {
                number.textContent = index + 1;
            }
        });
    }

    function saveOrder() {
        const order = Array.from(list.querySelectorAll('.progress-item')).map(item => item.dataset.id);
        if (status) {
            status.textContent = 'Menyimpan urutan...';
        }

        fetch("{{ route('eo.events.progress.reorder', $event) }}", {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ order })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal menyimpan urutan');
                }
                return response.json();
            })
            .then(() => {
                if (status) {
                    status.textContent = 'Urutan tahapan tersimpan.';
                }
            })
            .catch(() => {
                if (status) {
                    status.textContent = 'Gagal menyimpan urutan. Muat ulang halaman lalu coba lagi.';
                }
            });
    }

    new Sortable(list, {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'bg-blue-50',
        onEnd: function () {
            refreshNumbers();
            saveOrder();
        }
    });
});
</script>
@endpush
@endsection
