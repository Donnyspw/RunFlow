<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesertaEvent extends Model
{
    protected $table = 'peserta_event';

    protected $fillable = [
        'id_event',
        'id_kategori_lomba',
        'id_pendaftaran',
        'nama_peserta',
        'gender',
        'usia',
        'kategori',
        'ukuran_jersey',
        'waktu_daftar',
        'nominal_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'waktu_daftar' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'id_event');
    }

    public function kategoriLomba(): BelongsTo
    {
        return $this->belongsTo(EventKategoriLomba::class, 'id_kategori_lomba');
    }
}
