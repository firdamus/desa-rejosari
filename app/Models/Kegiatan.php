<?php

namespace App\Models;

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
}
