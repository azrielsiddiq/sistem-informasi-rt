<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Umkm extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'nama_pemilik',
        'kategori',
        'whatsapp',
        'alamat',
        'lokasi_maps',
        'jam_buka',
        'jam_tutup',
        'foto',
        'deskripsi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produks(): HasMany
    {
        return $this->hasMany(UmkmProduk::class);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', $this->whatsapp);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . $digits;
    }

    public function getMapsUrlAttribute(): string
    {
        if (! empty($this->lokasi_maps)) {
            if (str_starts_with($this->lokasi_maps, 'http://') || str_starts_with($this->lokasi_maps, 'https://')) {
                return $this->lokasi_maps;
            }

            return 'https://' . ltrim($this->lokasi_maps, '/');
        }

        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->nama_usaha);
    }
}
