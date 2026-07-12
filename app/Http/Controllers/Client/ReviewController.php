<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\EoReview;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $this->authorize('view', $event);

        if (! $event->isCompleted()) {
            return back()->with('error', 'Review hanya dapat diberikan setelah event berstatus Completed.');
        }

        if ($event->review()->exists()) {
            return back()->with('error', 'Anda sudah memberikan review untuk event ini.');
        }

        $validated = $request->validate([
            'rating'   => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ]);

        EoReview::create([
            'id_event'  => $event->id,
            'id_client' => $request->user()->id,
            'rating'    => $validated['rating'],
            'komentar'  => $validated['komentar'] ?? null,
        ]);

        return back()->with('success', 'Review berhasil dikirim. Terima kasih atas penilaian Anda.');
    }
}
