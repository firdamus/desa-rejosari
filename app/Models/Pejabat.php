<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pejabat extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'position',
        'period',
        'type',
        'image',
        'contact',
        'email',
        'profile',
        'quote',
        'sort_order',
    ];
}
