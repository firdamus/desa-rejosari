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
        'submitted_date',
    ];
}
