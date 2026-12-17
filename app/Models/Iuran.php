<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Iuran extends Model
{
    use HasFactory;

    public const BULAN_MAP = [
        'Januari' => 1,
        'Februari' => 2,
        'Maret' => 3,
        'April' => 4,
        'Mei' => 5,
        'Juni' => 6,
        'Juli' => 7,
        'Agustus' => 8,
        'September' => 9,
        'Oktober' => 10,
        'November' => 11,
        'Desember' => 12,
    ];

    protected $fillable = [
        'user_id',
        'bulan',
        'bulan_angka',
        'tahun',
        'total_dana',
        'nominal_per_kk',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'bulan_angka' => 'integer',
            'tahun' => 'integer',
            'total_dana' => 'integer',
            'nominal_per_kk' => 'integer',
        ];
    }

    public static function bulanToAngka(string $bulan): int
    {
        return self::BULAN_MAP[$bulan] ?? 1;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
