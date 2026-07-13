<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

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
        'deleted_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengirim');
    }

    public function isDeleted(): bool
    {
        return $this->deleted_at !== null;
    }

    public function hasAttachment(): bool
    {
        return ! $this->isDeleted() && filled($this->attachment_path);
    }

    public function attachmentIsImage(): bool
    {
        return $this->hasAttachment()
            && str_starts_with((string) $this->attachment_mime, 'image/');
    }

    public function previewText(): string
    {
        if ($this->isDeleted()) {
            return 'Pesan dihapus';
        }

        if (filled($this->isi_pesan)) {
            return $this->isi_pesan;
        }

        if (filled($this->attachment_name)) {
            return $this->attachment_name;
        }

        return 'Lampiran';
    }

    public function deleteForEveryone(): void
    {
        if ($this->isDeleted()) {
            return;
        }

        if (filled($this->attachment_path)) {
            Storage::disk('local')->delete($this->attachment_path);
        }

        $this->update([
            'isi_pesan' => null,
            'attachment_path' => null,
            'attachment_name' => null,
            'attachment_mime' => null,
            'attachment_size' => null,
            'deleted_at' => now(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toChatPayload(int $userId): array
    {
        $deleted = $this->isDeleted();

        return [
            'id' => $this->id,
            'isi_pesan' => $deleted ? null : $this->isi_pesan,
            'pengirim_name' => $this->pengirim->name,
            'is_me' => $this->id_pengirim === $userId,
            'time' => $this->created_at->format('H:i'),
            'is_deleted' => $deleted,
            'attachment_url' => $this->hasAttachment()
                ? route('messages.attachment', $this)
                : null,
            'attachment_name' => $deleted ? null : $this->attachment_name,
            'attachment_mime' => $deleted ? null : $this->attachment_mime,
            'attachment_size' => $deleted ? null : $this->attachment_size,
            'attachment_is_image' => $this->attachmentIsImage(),
        ];
    }
}
