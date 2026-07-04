<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventKategoriLomba extends Model
{
    protected $table = 'event_kategori_lomba';

    protected $fillable = [
        'id_event',
        'nama_kategori',
        'kuota',
        'urutan',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function peserta(): HasMany
    {
        return $this->hasMany(PesertaEvent::class, 'id_kategori_lomba');
    }

    public function getTerdaftarAttribute(): int
    {
        return $this->peserta()->count();
    }

    public function getPersenKuotaAttribute(): float
    {
        if ($this->kuota <= 0) {
            return 0;
        }

        return min(100, round(($this->terdaftar / $this->kuota) * 100, 1));
    }
}
