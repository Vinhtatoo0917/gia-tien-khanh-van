<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'couple_name', 'phone', 'wedding_date', 'product_id',
        'package_name', 'notes', 'status',
    ];

    protected $casts = [
        'wedding_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
