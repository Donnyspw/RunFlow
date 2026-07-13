<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MessageAttachmentController extends Controller
{
    public function show(Message $message): StreamedResponse|Response
    {
        $message->loadMissing('event');
        $this->authorize('view', $message->event);

        if ($message->isDeleted() || ! $message->hasAttachment() || ! Storage::disk('local')->exists($message->attachment_path)) {
            abort(404, 'Lampiran pesan tidak ditemukan.');
        }

        if ($message->attachmentIsImage()) {
            return Storage::disk('local')->response(
                $message->attachment_path,
                $message->attachment_name,
                ['Content-Type' => $message->attachment_mime],
            );
        }

        return Storage::disk('local')->download(
            $message->attachment_path,
            $message->attachment_name,
            ['Content-Type' => $message->attachment_mime],
        );
    }
}
