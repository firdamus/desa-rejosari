<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaranMasukan extends Model
{
    protected $fillable = [
        'name',
        'email',
        'category',
        'message',
        'status',
        'response',
        'responded_at',
        'submitted_date',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];
}
