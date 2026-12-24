<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceTier extends Model
{
    protected $fillable = ['title', 'label', 'price_text', 'items', 'is_featured', 'sort_order'];

    protected $casts = [
        'items' => 'array',
        'is_featured' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
