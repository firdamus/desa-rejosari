<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Monografi extends Model
{
    protected $fillable = [
        'section',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];
}
