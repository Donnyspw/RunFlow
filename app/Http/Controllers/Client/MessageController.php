<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $messages = Message::whereHas('event', fn($q) => $q->where('id_client', $user->id))
            ->with(['event', 'pengirim'])
            ->latest()
            ->paginate(20);

        return view('client.messages.index', compact('messages'));
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $this->authorize('view', $event);

        $request->validate([
            'isi_pesan' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'id_event'   => $event->id,
            'id_pengirim' => $request->user()->id,
            'isi_pesan'  => $request->isi_pesan,
        ]);

        return back()->with('success', 'Pesan berhasil dikirim.');
    }
}
