<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = [
        'title',
        'date',
        'time',
        'location',
        'description',
        'organizer',
        'status',
    ];

    /**
     * Safely parse calendar day & 3-letter Indonesian month from various date formats.
     *
     * @return array{day: string, month: string}
     */
    public function getCalendarPartsAttribute(): array
    {
        $raw = trim((string) $this->date);
        $monthsId = [
            'januari' => 'JAN', 'jan' => 'JAN',
            'februari' => 'FEB', 'feb' => 'FEB', 'pebruari' => 'FEB',
            'maret' => 'MAR', 'mar' => 'MAR',
            'april' => 'APR', 'apr' => 'APR',
            'mei' => 'MEI', 'may' => 'MEI',
            'juni' => 'JUN', 'jun' => 'JUN',
            'juli' => 'JUL', 'jul' => 'JUL',
            'agustus' => 'AGU', 'agu' => 'AGU', 'aug' => 'AGU',
            'september' => 'SEP', 'sep' => 'SEP',
            'oktober' => 'OKT', 'okt' => 'OKT', 'oct' => 'OKT',
            'november' => 'NOV', 'nov' => 'NOV',
            'desember' => 'DES', 'des' => 'DES', 'dec' => 'DES',
        ];

        // ISO or numeric format e.g. 2026-06-15 or 15/06/2026
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $raw, $m)) {
            $monthNames = [1 => 'JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];

            return [
                'day' => str_pad($m[3], 2, '0', STR_PAD_LEFT),
                'month' => $monthNames[(int) $m[2]] ?? 'JAN',
            ];
        }

        // Pattern like "Senin, 15 Juni 2026" or "15 Juni 2026"
        if (preg_match('/(\d{1,2})\s+([A-Za-z]+)/u', $raw, $m)) {
            $monthKey = mb_strtolower($m[2]);

            return [
                'day' => str_pad($m[1], 2, '0', STR_PAD_LEFT),
                'month' => $monthsId[$monthKey] ?? strtoupper(substr($m[2], 0, 3)),
            ];
        }

        try {
            $parsed = Carbon::parse($raw);
            $monthNames = [1 => 'JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];

            return [
                'day' => $parsed->format('d'),
                'month' => $monthNames[(int) $parsed->format('n')] ?? 'JAN',
            ];
        } catch (\Throwable) {
            return ['day' => '--', 'month' => 'AGD'];
        }
    }
}
