<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlbumMedia extends Model
{
    protected $table = 'album_media';

    protected $fillable = [
        'section', 'album_key', 'caption', 'url', 'public_id',
        'original_size_kb', 'compressed_size_kb', 'is_wide', 'sort_order',
    ];

    protected $casts = [
        'is_wide' => 'boolean',
    ];
}
