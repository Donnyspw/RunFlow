<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'id_client',
        'nama_event',
        'kategori_event',
        'target_peserta',
        'tanggal_event',
        'file_tor',
        'status_event',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_event' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_client');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(EventProgress::class, 'id_event')->orderBy('urutan')->orderBy('id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'id_event');
    }

    public function aiChats(): HasMany
    {
        return $this->hasMany(AiChat::class, 'id_event')->oldest();
    }

    public function peserta(): HasMany
    {
        return $this->hasMany(PesertaEvent::class, 'id_event');
    }

    public function kategoriLomba(): HasMany
    {
        return $this->hasMany(EventKategoriLomba::class, 'id_event')->orderBy('urutan');
    }

    public function getTotalKuotaKategoriAttribute(): int
    {
        return $this->kategoriLomba->sum('kuota');
    }

    public function getJumlahPesertaAttribute(): int
    {
        return $this->peserta()->count();
    }

    public function getDemografiGenderAttribute(): array
    {
        return $this->peserta()
            ->selectRaw('gender, COUNT(*) as total')
            ->groupBy('gender')
            ->pluck('total', 'gender')
            ->toArray();
    }

    public function getDemografiKategoriAttribute(): array
    {
        return $this->peserta()
            ->selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();
    }

    public function getDemografiUsiaAttribute(): array
    {
        return $this->peserta()
            ->selectRaw("
                SUM(CASE WHEN usia < 20 THEN 1 ELSE 0 END) as 'under_20',
                SUM(CASE WHEN usia BETWEEN 20 AND 29 THEN 1 ELSE 0 END) as '20-29',
                SUM(CASE WHEN usia BETWEEN 30 AND 39 THEN 1 ELSE 0 END) as '30-39',
                SUM(CASE WHEN usia BETWEEN 40 AND 49 THEN 1 ELSE 0 END) as '40-49',
                SUM(CASE WHEN usia >= 50 THEN 1 ELSE 0 END) as '50+'
            ")
            ->first()
            ?->toArray() ?? [];
    }
}
