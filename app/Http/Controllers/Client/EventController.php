<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = $request->user()
            ->events()
            ->latest()
            ->paginate(10);

        return view('client.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('client.events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_event'     => ['required', 'string', 'max:255'],
            'kategori_event' => ['required', 'string', 'max:255'],
            'target_peserta' => ['required', 'integer', 'min:1'],
            'tanggal_event'  => ['required', 'date'],
            'file_tor'       => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $filePath = null;
        if ($request->hasFile('file_tor')) {
            $filePath = $request->file('file_tor')->store('tor', 'public');
        }

        $request->user()->events()->create([
            'nama_event'     => $validated['nama_event'],
            'kategori_event' => $validated['kategori_event'],
            'target_peserta' => $validated['target_peserta'],
            'tanggal_event'  => $validated['tanggal_event'],
            'file_tor'       => $filePath,
            'status_event'   => 'Pending',
        ]);

        return redirect()->route('client.events.index')
            ->with('success', 'Event berhasil dibuat.');
    }

    public function show(Event $event): View
    {
        $this->authorize('view', $event);

        $event->load(['progress', 'messages.pengirim', 'peserta']);

        $stats = [
            'jumlah_peserta'    => $event->peserta->count(),
            'gender'            => $event->peserta->groupBy('gender')->map->count(),
            'kategori'          => $event->peserta->groupBy('kategori')->map->count(),
        ];

        $usiaGroups = [
            'under_20' => $event->peserta->filter(fn($p) => $p->usia < 20)->count(),
            '20-29'    => $event->peserta->filter(fn($p) => $p->usia >= 20 && $p->usia <= 29)->count(),
            '30-39'    => $event->peserta->filter(fn($p) => $p->usia >= 30 && $p->usia <= 39)->count(),
            '40-49'    => $event->peserta->filter(fn($p) => $p->usia >= 40 && $p->usia <= 49)->count(),
            '50plus'   => $event->peserta->filter(fn($p) => $p->usia >= 50)->count(),
        ];

        return view('client.events.show', compact('event', 'stats', 'usiaGroups'));
    }

    public function chat(Request $request, Event $event)
    {
        $this->authorize('view', $event);

        $request->validate([
            'pertanyaan' => ['required', 'string', 'max:1000'],
        ]);

        $event->load(['peserta', 'progress']);

        $context = $this->buildContext($event);
        $jawaban = $this->callLLM($request->pertanyaan, $context);

        return back()->with('ai_response', $jawaban)->with('ai_question', $request->pertanyaan);
    }

    private function buildContext(Event $event): string
    {
        $peserta    = $event->peserta;
        $jumlah     = $peserta->count();
        $laki       = $peserta->where('gender', 'L')->count();
        $perempuan  = $peserta->where('gender', 'P')->count();
        $kategori   = $peserta->groupBy('kategori')->map->count()->toArray();
        $progress   = $event->progress->map(fn($p) => "{$p->nama_tahapan} ({$p->status_tahapan})")->join(', ');

        $kategoriStr = collect($kategori)->map(fn($c, $k) => "$k: $c")->join(', ');

        return "Event: {$event->nama_event}\n"
            . "Kategori: {$event->kategori_event}\n"
            . "Tanggal: {$event->tanggal_event->format('d M Y')}\n"
            . "Target Peserta: {$event->target_peserta}\n"
            . "Jumlah Peserta Terdaftar: $jumlah\n"
            . "Gender - Laki-laki: $laki, Perempuan: $perempuan\n"
            . "Kategori Peserta: $kategoriStr\n"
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
                            ['parts' => [['text' => $prompt]]]
                        ]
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
