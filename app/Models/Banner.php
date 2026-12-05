<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'content',
        'image',
        'release_date',
        'is_featured',
        'tag',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];
}
