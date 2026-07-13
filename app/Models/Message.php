<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'id_event',
        'id_pengirim',
        'isi_pesan',
        'attachment_path',
        'attachment_name',
        'attachment_mime',
        'attachment_size',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengirim');
    }

    public function hasAttachment(): bool
    {
        return filled($this->attachment_path);
    }

    public function attachmentIsImage(): bool
    {
        return $this->hasAttachment()
            && str_starts_with((string) $this->attachment_mime, 'image/');
    }

    /**
     * @return array<string, mixed>
     */
    public function toChatPayload(int $userId): array
    {
        return [
            'id' => $this->id,
            'isi_pesan' => $this->isi_pesan,
            'pengirim_name' => $this->pengirim->name,
            'is_me' => $this->id_pengirim === $userId,
            'time' => $this->created_at->format('H:i'),
            'attachment_url' => $this->hasAttachment()
                ? route('messages.attachment', $this)
                : null,
            'attachment_name' => $this->attachment_name,
            'attachment_mime' => $this->attachment_mime,
            'attachment_size' => $this->attachment_size,
            'attachment_is_image' => $this->attachmentIsImage(),
        ];
    }
}
