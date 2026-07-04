<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Ambil event milik client yang punya pesan
        // Load semua pesan agar bisa hitung unread + ambil preview terbaru
        $conversations = $user->events()
            ->whereHas('messages')
            ->with(['messages' => fn($q) => $q->with('pengirim')->latest()])
            ->get()
            ->sortByDesc(fn($event) => $event->messages->first()?->created_at)
            ->values();

        return view('client.messages.index', compact('conversations'));
    }

    public function fetch(Request $request, Event $event): JsonResponse
    {
        $this->authorize('view', $event);

        $afterId = $request->integer('after_id', 0);

        $messages = $event->messages()
            ->with('pengirim')
            ->when($afterId, fn($q) => $q->where('id', '>', $afterId))
            ->get()
            ->map(fn($msg) => [
                'id'           => $msg->id,
                'isi_pesan'    => $msg->isi_pesan,
                'pengirim_name' => $msg->pengirim->name,
                'is_me'        => $msg->id_pengirim === auth()->id(),
                'time'         => $msg->created_at->format('H:i'),
            ]);

        return response()->json($messages);
    }

    public function store(Request $request, Event $event): JsonResponse|RedirectResponse
    {
        $this->authorize('view', $event);

        $request->validate([
            'isi_pesan' => ['required', 'string', 'max:2000'],
        ]);

        $msg = Message::create([
            'id_event'    => $event->id,
            'id_pengirim' => $request->user()->id,
            'isi_pesan'   => $request->isi_pesan,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'id'            => $msg->id,
                'isi_pesan'     => $msg->isi_pesan,
                'pengirim_name' => $request->user()->name,
                'is_me'         => true,
                'time'          => $msg->created_at->format('H:i'),
            ], 201);
        }

        return back()->with('success', 'Pesan berhasil dikirim.');
    }
}
