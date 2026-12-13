<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    protected $table = 'wisata';
    protected $primaryKey = 'id_wisata';

    protected $fillable = [
        'id_wisata',
        'gambar',
        'nama_wisata',
        'lokasi',
        'harga_tiket',
        'jam_operasional',
        'deskripsi',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar
            ? asset('wisata/' . basename($this->gambar))
            : null;
    }

    public function getHargaFormatAttribute(): string
    {
        return $this->harga_tiket > 0
            ? 'Rp ' . number_format($this->harga_tiket, 0, ',', '.')
            : 'Gratis';
    }
}