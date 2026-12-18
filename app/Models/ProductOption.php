<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductOption extends Model
{
    protected $fillable = ['product_id', 'label_ar', 'label_en', 'price_adjust', 'stock', 'sort_order'];

    protected $casts = ['price_adjust' => 'decimal:2', 'stock' => 'integer'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getLabelAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->label_ar : $this->label_en;
    }
}
