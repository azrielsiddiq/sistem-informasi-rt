<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'jumlah_total',
        'jumlah_tersedia',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_total' => 'integer',
            'jumlah_tersedia' => 'integer',
        ];
    }

    public function peminjamans(): HasMany
    {
        return $this->hasMany(PeminjamanFasilitas::class, 'fasilitas_id');
    }
}
