<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventProgress extends Model
{
    protected $table = 'event_progress';

    protected $fillable = [
        'id_event',
        'nama_tahapan',
        'status_tahapan',
        'catatan',
        'urutan',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'id_event');
    }
}
