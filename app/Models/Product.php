<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'slug',
        'pelapak_id',
        'name',
        'price',
        'unit',
        'is_available',
        'description',
        'image',
        'category',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price' => 'integer',
    ];

    public function pelapak(): BelongsTo
    {
        return $this->belongsTo(Pelapak::class);
    }
}
