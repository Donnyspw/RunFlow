<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        $messages = Message::with(['event', 'pengirim'])
            ->latest()
            ->paginate(20);

        return view('eo.messages.index', compact('messages'));
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'isi_pesan' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'id_event'    => $event->id,
            'id_pengirim' => $request->user()->id,
            'isi_pesan'   => $request->isi_pesan,
        ]);

        return back()->with('success', 'Pesan berhasil dikirim.');
    }
}
