<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'content',
        'image',
        'published_date',
        'category',
        'author',
        'views',
    ];
}
