<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'variant_id', 'product_name_ar', 'product_name_en',
        'variant_label', 'unit_price', 'quantity', 'line_total',
    ];

    protected $casts = ['unit_price' => 'decimal:2', 'line_total' => 'decimal:2', 'quantity' => 'integer'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getProductNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->product_name_ar : $this->product_name_en;
    }
}
