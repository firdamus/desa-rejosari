<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apbdes extends Model
{
    protected $table = 'apbdes';

    protected $fillable = [
        'tahun',
        'kategori',
        'uraian',
        'anggaran',
        'realisasi',
        'keterangan',
        'sort_order',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'anggaran' => 'integer',
        'realisasi' => 'integer',
        'sort_order' => 'integer',
    ];

    public function getPersentaseAttribute(): float
    {
        if ($this->anggaran <= 0) {
            return 0.0;
        }

        return min(100.0, round(($this->realisasi / $this->anggaran) * 100, 1));
    }
}
