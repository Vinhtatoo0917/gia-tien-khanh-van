<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code', 'slug', 'title', 'tone', 'tone_key', 'price_text',
        'description', 'specs', 'includes', 'service_tier_id', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'specs' => 'array',
        'includes' => 'array',
        'is_active' => 'boolean',
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true)->orderBy('sort_order');
    }

    public function tier()
    {
        return $this->belongsTo(ServiceTier::class, 'service_tier_id');
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
