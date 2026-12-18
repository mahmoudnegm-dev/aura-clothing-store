<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'size', 'color_ar', 'color_en', 'color_hex', 'price_adjust', 'stock'];

    protected $casts = ['price_adjust' => 'decimal:2', 'stock' => 'integer'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getColorAttribute(): ?string
    {
        if (! $this->color_ar && ! $this->color_en) {
            return null;
        }

        return app()->getLocale() === 'ar' ? $this->color_ar : $this->color_en;
    }

    public function getLabelAttribute(): string
    {
        $parts = array_filter([$this->size, $this->color]);
        $label = implode(' / ', $parts);

        return $label !== '' ? $label : __('shop.product.standard');
    }
}
