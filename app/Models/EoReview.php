<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EoReview extends Model
{
    protected $fillable = [
        'id_event',
        'id_client',
        'rating',
        'komentar',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_client');
    }
}
