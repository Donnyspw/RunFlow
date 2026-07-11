<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventTorController extends Controller
{
    public function download(Event $event): StreamedResponse|Response
    {
        $this->authorize('view', $event);

        if (! $event->file_tor) {
            abort(404, 'File TOR tidak ditemukan.');
        }

        $disk = $this->resolveTorDisk($event->file_tor);

        if ($disk === null) {
            abort(404, 'File TOR tidak ditemukan di server.');
        }

        return Storage::disk($disk)->download(
            $event->file_tor,
            $this->downloadFilename($event),
        );
    }

    private function resolveTorDisk(string $path): ?string
    {
        if (Storage::disk('local')->exists($path)) {
            return 'local';
        }

        if (Storage::disk('public')->exists($path)) {
            return 'public';
        }

        return null;
    }

    private function downloadFilename(Event $event): string
    {
        $extension = pathinfo($event->file_tor, PATHINFO_EXTENSION) ?: 'pdf';
        $slug = Str::slug($event->nama_event) ?: 'event';

        return "TOR-{$slug}.{$extension}";
    }
}
