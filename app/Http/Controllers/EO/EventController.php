<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    private const TAHAPAN_STATUSES = ['Pending', 'In Progress', 'Done'];

    /** Map UI value to DB enum (legacy column uses "On Progress"). */
    private function normalizeTahapanStatus(string $status): string
    {
        return in_array($status, ['In Progress', 'On Progress'], true) ? 'On Progress' : $status;
    }

    public function show(Event $event): View
    {
        $event->load(['client', 'progress', 'messages.pengirim', 'peserta.kategoriLomba', 'kategoriLomba', 'review.client']);

        $firstUnreadId = $event->messages
            ->where('id_pengirim', '!=', auth()->id())
            ->whereNull('read_at')
            ->sortBy('id')
            ->first()?->id;

        if ($firstUnreadId) {
            $event->messages()
                ->where('id_pengirim', '!=', auth()->id())
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $kategoriStats = $event->kategoriLomba->map(function ($kat) use ($event) {
            $terdaftar = $event->peserta->where('id_kategori_lomba', $kat->id)->count();

            return [
                'nama'      => $kat->nama_kategori,
                'kuota'     => $kat->kuota,
                'terdaftar' => $terdaftar,
                'persen'    => $kat->kuota > 0 ? min(100, round(($terdaftar / $kat->kuota) * 100, 1)) : 0,
                'sisa'      => max(0, $kat->kuota - $terdaftar),
            ];
        });

        $stats = [
            'jumlah_peserta' => $event->peserta->count(),
            'gender'         => $event->peserta->groupBy('gender')->map->count(),
        ];

        return view('eo.events.show', compact('event', 'stats', 'kategoriStats', 'firstUnreadId'));
    }

    public function approve(Request $request, Event $event): RedirectResponse
    {
        if (! $event->isPending()) {
            return back()->with('error', 'Hanya event berstatus Pending yang dapat disetujui.');
        }

        $event->update([
            'status_event'     => 'In Progress',
            'alasan_penolakan' => null,
            'ditinjau_pada'    => now(),
            'ditinjau_oleh'    => $request->user()->id,
        ]);

        return back()->with('success', 'Event berhasil disetujui dan status diubah menjadi In Progress.');
    }

    public function reject(Request $request, Event $event): RedirectResponse
    {
        if (! $event->isPending()) {
            return back()->with('error', 'Hanya event berstatus Pending yang dapat ditolak.');
        }

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min'       => 'Alasan penolakan minimal 10 karakter.',
        ]);

        $event->update([
            'status_event'     => 'Rejected',
            'alasan_penolakan' => $validated['alasan_penolakan'],
            'ditinjau_pada'    => now(),
            'ditinjau_oleh'    => $request->user()->id,
        ]);

        return back()->with('success', 'Event ditolak. Alasan penolakan telah dikirim ke Client.');
    }

    public function updateStatus(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'status_event' => ['required', 'in:Pending,In Progress,Completed,Rejected'],
        ]);

        $data = ['status_event' => $request->status_event];

        if ($request->status_event === 'Rejected') {
            $request->validate([
                'alasan_penolakan' => ['required', 'string', 'min:10', 'max:1000'],
            ], [
                'alasan_penolakan.required' => 'Alasan penolakan wajib diisi saat menolak event.',
            ]);
            $data['alasan_penolakan'] = $request->alasan_penolakan;
            $data['ditinjau_pada'] = now();
            $data['ditinjau_oleh'] = $request->user()->id;
        }

        if ($request->status_event === 'In Progress' && $event->isPending()) {
            $data['ditinjau_pada'] = now();
            $data['ditinjau_oleh'] = $request->user()->id;
            $data['alasan_penolakan'] = null;
        }

        if ($request->status_event !== 'Rejected') {
            $data['alasan_penolakan'] = $request->status_event === 'Pending' ? $event->alasan_penolakan : null;
        }

        $event->update($data);

        return back()->with('success', 'Status event berhasil diperbarui.');
    }

    public function storeProgress(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'nama_tahapan'   => ['required', 'string', 'max:255'],
            'status_tahapan' => ['required', Rule::in([...self::TAHAPAN_STATUSES, 'On Progress'])],
            'catatan'        => ['nullable', 'string', 'max:1000'],
        ]);

        EventProgress::create([
            'id_event'       => $event->id,
            'nama_tahapan'   => $request->nama_tahapan,
            'status_tahapan' => $this->normalizeTahapanStatus($request->status_tahapan),
            'catatan'        => $request->catatan,
            'urutan'         => $event->progress()->max('urutan') + 1,
        ]);

        return back()->with('success', 'Progress berhasil ditambahkan.');
    }

    public function applyProgressTemplate(Event $event): RedirectResponse
    {
        $template = config('runflow.progress_template', []);
        $existing = $event->progress()->pluck('nama_tahapan')->map(fn ($name) => strtolower($name))->all();
        $nextOrder = (int) $event->progress()->max('urutan') + 1;
        $created = 0;

        foreach ($template as $step) {
            if (in_array(strtolower($step), $existing, true)) {
                continue;
            }

            EventProgress::create([
                'id_event'       => $event->id,
                'nama_tahapan'   => $step,
                'status_tahapan' => 'Pending',
                'catatan'        => null,
                'urutan'         => $nextOrder++,
            ]);

            $created++;
        }

        if ($created === 0) {
            return back()->with('success', 'Template progress sudah pernah diterapkan.');
        }

        return back()->with('success', "{$created} tahapan template berhasil ditambahkan.");
    }

    public function updateProgress(Request $request, EventProgress $progress): RedirectResponse
    {
        $request->validate([
            'nama_tahapan'   => ['required', 'string', 'max:255'],
            'status_tahapan' => ['required', Rule::in([...self::TAHAPAN_STATUSES, 'On Progress'])],
            'catatan'        => ['nullable', 'string', 'max:1000'],
        ]);

        $progress->update([
            'nama_tahapan'   => $request->nama_tahapan,
            'status_tahapan' => $this->normalizeTahapanStatus($request->status_tahapan),
            'catatan'        => $request->catatan,
        ]);

        return back()->with('success', 'Progress berhasil diperbarui.');
    }

    public function destroyProgress(EventProgress $progress): RedirectResponse
    {
        $progress->delete();

        return back()->with('success', 'Progress berhasil dihapus.');
    }

    public function reorderProgress(Request $request, Event $event)
    {
        $validated = $request->validate([
            'order'   => ['required', 'array'],
            'order.*' => ['required', 'integer'],
        ]);

        $validIds = $event->progress()->pluck('id')->all();

        foreach ($validated['order'] as $index => $progressId) {
            if (! in_array((int) $progressId, $validIds, true)) {
                continue;
            }

            EventProgress::where('id', $progressId)
                ->where('id_event', $event->id)
                ->update(['urutan' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan progress berhasil disimpan.']);
    }
}
