<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AiChat;
use App\Models\Event;
use App\Models\EventKategoriLomba;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function create(): View
    {
        $jenisEventOptions = config('runflow.jenis_event', []);
        $kategoriPresets = config('runflow.kategori_lomba_presets', []);

        return view('client.events.create', compact('jenisEventOptions', 'kategoriPresets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $jenisEventOptions = config('runflow.jenis_event', []);

        $validated = $request->validate([
            'nama_event'     => ['required', 'string', 'max:255'],
            'kategori_event' => ['required', Rule::in($jenisEventOptions)],
            'target_peserta' => ['required', 'integer', 'min:1'],
            'tanggal_event'  => ['required', 'date'],
            'file_tor'       => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'kategori_lomba'           => ['required', 'array', 'min:1'],
            'kategori_lomba.*.nama'    => ['required', 'string', 'max:100'],
            'kategori_lomba.*.kuota'   => ['required', 'integer', 'min:1'],
        ], [
            'kategori_lomba.required' => 'Minimal satu kategori lomba harus diisi.',
            'kategori_lomba.*.nama.required' => 'Nama kategori lomba wajib diisi.',
            'kategori_lomba.*.kuota.required' => 'Kuota kategori lomba wajib diisi.',
        ]);

        $filePath = null;
        if ($request->hasFile('file_tor')) {
            $filePath = $request->file('file_tor')->store('tor', 'public');
        }

        $event = $request->user()->events()->create([
            'nama_event'     => $validated['nama_event'],
            'kategori_event' => $validated['kategori_event'],
            'target_peserta' => $validated['target_peserta'],
            'tanggal_event'  => $validated['tanggal_event'],
            'file_tor'       => $filePath,
            'status_event'   => 'Pending',
        ]);

        foreach ($validated['kategori_lomba'] as $index => $kat) {
            EventKategoriLomba::create([
                'id_event'      => $event->id,
                'nama_kategori' => trim($kat['nama']),
                'kuota'         => (int) $kat['kuota'],
                'urutan'        => $index,
            ]);
        }

        return redirect()->route('client.dashboard')
            ->with('success', 'Event berhasil dibuat.');
    }

    public function show(Event $event): View
    {
        $this->authorize('view', $event);

        $event->load(['progress', 'messages.pengirim', 'peserta.kategoriLomba', 'kategoriLomba', 'aiChats.user']);

        // Catat ID pesan pertama yang belum dibaca (dari EO) sebelum ditandai
        $firstUnreadId = $event->messages
            ->where('id_pengirim', '!=', auth()->id())
            ->whereNull('read_at')
            ->sortBy('id')
            ->first()?->id;

        // Tandai semua pesan dari EO sebagai sudah dibaca
        if ($firstUnreadId) {
            $event->messages()
                ->where('id_pengirim', '!=', auth()->id())
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $kategoriStats = $event->kategoriLomba->map(function ($kat) use ($event) {
            $terdaftar = $event->peserta->where('id_kategori_lomba', $kat->id)->count();

            return [
                'id'         => $kat->id,
                'nama'       => $kat->nama_kategori,
                'kuota'      => $kat->kuota,
                'terdaftar'  => $terdaftar,
                'persen'     => $kat->kuota > 0 ? min(100, round(($terdaftar / $kat->kuota) * 100, 1)) : 0,
                'sisa'       => max(0, $kat->kuota - $terdaftar),
            ];
        });

        $stats = [
            'jumlah_peserta' => $event->peserta->count(),
            'gender'         => $event->peserta->groupBy('gender')->map->count(),
        ];

        $usiaGroups = [
            'under_20' => $event->peserta->filter(fn ($p) => $p->usia !== null && $p->usia < 20)->count(),
            '20-29'    => $event->peserta->filter(fn ($p) => $p->usia >= 20 && $p->usia <= 29)->count(),
            '30-39'    => $event->peserta->filter(fn ($p) => $p->usia >= 30 && $p->usia <= 39)->count(),
            '40-49'    => $event->peserta->filter(fn ($p) => $p->usia >= 40 && $p->usia <= 49)->count(),
            '50+'   => $event->peserta->filter(fn ($p) => $p->usia >= 50)->count(),
        ];

        $revenueStats = $event->kategoriLomba->map(function ($kat) use ($event) {
            $pesertaKat = $event->peserta->where('id_kategori_lomba', $kat->id);
            $terdaftar = $pesertaKat->count();
            $revenue = $pesertaKat->sum('nominal_pembayaran');

            return [
                'id'         => $kat->id,
                'nama'       => $kat->nama_kategori,
                'terdaftar'  => $terdaftar,
                'revenue'    => $revenue,
                'rata_harga' => $terdaftar > 0 ? (int) round($pesertaKat->avg('nominal_pembayaran')) : 0,
            ];
        });

        $totalRevenue = $event->peserta->sum('nominal_pembayaran');
        $rataRataBayar = $stats['jumlah_peserta'] > 0
            ? (int) round($event->peserta->avg('nominal_pembayaran'))
            : 0;

        return view('client.events.show', compact(
            'event',
            'stats',
            'usiaGroups',
            'kategoriStats',
            'firstUnreadId',
            'revenueStats',
            'totalRevenue',
            'rataRataBayar',
        ));
    }

    public function chat(Request $request, Event $event)
    {
        $this->authorize('view', $event);

        $request->validate([
            'pertanyaan' => ['required', 'string', 'max:1000'],
        ]);

        $event->load(['peserta', 'progress', 'kategoriLomba']);

        $context = $this->buildContext($event);
        $jawaban = $this->callLLM($request->pertanyaan, $context);

        AiChat::create([
            'id_event'   => $event->id,
            'id_user'    => $request->user()->id,
            'pertanyaan' => $request->pertanyaan,
            'jawaban'    => $jawaban,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'pertanyaan'  => $request->pertanyaan,
                'jawaban'     => $jawaban,
                'time'        => now()->format('H:i'),
                'user_initial'=> strtoupper(substr($request->user()->name, 0, 1)),
            ]);
        }

        return back()->with('success', 'Jawaban AI berhasil disimpan.');
    }

    private function buildContext(Event $event): string
    {
        $peserta   = $event->peserta;
        $jumlah    = $peserta->count();
        $laki      = $peserta->where('gender', 'L')->count();
        $perempuan = $peserta->where('gender', 'P')->count();
        $progress  = $event->progress->map(fn ($p) => "{$p->nama_tahapan} ({$p->status_tahapan})")->join(', ');

        $kategoriLombaStr = $event->kategoriLomba->map(function ($kat) use ($peserta) {
            $terdaftar = $peserta->where('id_kategori_lomba', $kat->id)->count();

            return "{$kat->nama_kategori}: {$terdaftar}/{$kat->kuota}";
        })->join(', ');

        $totalRevenue = $peserta->sum('nominal_pembayaran');
        $revenuePerKategori = $event->kategoriLomba->map(function ($kat) use ($peserta) {
            $revenue = $peserta->where('id_kategori_lomba', $kat->id)->sum('nominal_pembayaran');

            return "{$kat->nama_kategori}: Rp " . number_format($revenue, 0, ',', '.');
        })->join(', ');

        return "Event: {$event->nama_event}\n"
            . "Jenis Event: {$event->kategori_event}\n"
            . "Tanggal: {$event->tanggal_event->format('d M Y')}\n"
            . "Target Peserta: {$event->target_peserta}\n"
            . "Jumlah Peserta Terdaftar: $jumlah\n"
            . "Gender - Laki-laki: $laki, Perempuan: $perempuan\n"
            . "Kategori Lomba: $kategoriLombaStr\n"
            . "Total Revenue: Rp " . number_format($totalRevenue, 0, ',', '.') . "\n"
            . "Revenue per Kategori: $revenuePerKategori\n"
            . "Progress Tahapan: $progress\n"
            . "Status Event: {$event->status_event}";
    }

    private function callLLM(string $pertanyaan, string $context): string
    {
        $apiKey   = config('services.llm.api_key');
        $provider = config('services.llm.provider', 'gemini');
        $apiUrl   = config('services.llm.api_url');

        if (empty($apiKey)) {
            return 'Fitur AI tidak tersedia saat ini. Silakan konfigurasi LLM_API_KEY.';
        }

        $prompt = "Kamu adalah asisten analitik event lari. Berikut data event:\n\n{$context}\n\nPertanyaan: {$pertanyaan}";

        try {
            $client = new \GuzzleHttp\Client(['timeout' => 30]);

            if ($provider === 'gemini') {
                $response = $client->post($apiUrl . '?key=' . $apiKey, [
                    'json' => [
                        'contents' => [
                            ['parts' => [['text' => $prompt]]],
                        ],
                    ],
                    'headers' => ['Content-Type' => 'application/json'],
                ]);

                $data = json_decode($response->getBody()->getContents(), true);

                return $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Tidak ada jawaban dari AI.';
            }

            $response = $client->post($apiUrl, [
                'json' => [
                    'model'    => 'gpt-3.5-turbo',
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return $data['choices'][0]['message']['content'] ?? 'Tidak ada jawaban dari AI.';
        } catch (\Exception $e) {
            return 'Gagal menghubungi layanan AI: ' . $e->getMessage();
        }
    }
}
