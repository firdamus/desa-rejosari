<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratRequest extends Model
{
    protected $fillable = [
        'tracking_code',
        'jenis_surat',
        'nama_pemohon',
        'nik',
        'no_hp',
        'dusun',
        'alamat',
        'keperluan',
        'keterangan',
        'status',
        'nomor_surat',
        'catatan_admin',
    ];

    /**
     * Available official village letter types.
     *
     * @return array<int, string>
     */
    public static function jenisList(): array
    {
        return [
            'Surat Pengantar RT/RW & Desa',
            'Surat Keterangan Domisili',
            'Surat Keterangan Tidak Mampu (SKTM)',
            'Surat Keterangan Usaha (SKU)',
            'Surat Keterangan Belum Menikah',
            'Surat Keterangan Kelahiran / Kematian',
            'Surat Pengantar SKCK',
        ];
    }
}
