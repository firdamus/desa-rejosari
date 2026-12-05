<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelapak extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'phone',
        'address',
        'avatar',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
