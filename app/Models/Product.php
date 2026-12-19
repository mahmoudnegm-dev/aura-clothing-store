<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'gender', 'name_ar', 'name_en', 'slug', 'sku', 'description_ar',
        'description_en', 'material_ar', 'material_en', 'price', 'compare_price', 'stock',
        'is_active', 'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function getDescriptionAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? $this->description_ar : $this->description_en;
    }

    public function getCoverAttribute(): ?string
    {
        $image = $this->relationLoaded('images') ? $this->images->first() : $this->images()->first();

        return $image?->path;
    }

    /** Distinct sizes that still have stock, in a natural order. */
    public function sizes(): array
    {
        $variants = $this->relationLoaded('variants') ? $this->variants : $this->variants()->get();
        $sizes = $variants->where('stock', '>', 0)->pluck('size')->filter()->unique()->values()->all();
        usort($sizes, fn ($a, $b) => static::sizeRank($a) <=> static::sizeRank($b) ?: strcmp($a, $b));

        return $sizes;
    }

    /** Distinct colours: [hex, name, in_stock] */
    public function colors(): array
    {
        $variants = $this->relationLoaded('variants') ? $this->variants : $this->variants()->get();
        $out = [];
        foreach ($variants as $variant) {
            if (! $variant->color_ar && ! $variant->color_en) {
                continue;
            }
            $key = mb_strtolower(($variant->color_en ?: $variant->color_ar).'|'.($variant->color_hex ?: ''));
            $out[$key] ??= [
                'hex' => $variant->color_hex,
                'name' => $variant->color,
                'in_stock' => false,
            ];
            if ($variant->stock > 0) {
                $out[$key]['in_stock'] = true;
            }
        }

        return array_values($out);
    }

    public function getInStockAttribute(): bool
    {
        $variants = $this->relationLoaded('variants') ? $this->variants : $this->variants()->get();
        if ($variants->count() > 0) {
            return $variants->sum('stock') > 0;
        }

        return $this->stock > 0;
    }

    public function getTotalStockAttribute(): int
    {
        $variants = $this->relationLoaded('variants') ? $this->variants : $this->variants()->get();

        return $variants->count() > 0 ? (int) $variants->sum('stock') : (int) $this->stock;
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (! $this->compare_price || (float) $this->compare_price <= (float) $this->price) {
            return null;
        }

        return (int) round((1 - ((float) $this->price / (float) $this->compare_price)) * 100);
    }

    public function getAverageRatingAttribute(): ?float
    {
        $avg = $this->approvedReviews()->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }


    public function getGenderLabelAttribute(): string
    {
        return __('shop.gender.'.$this->gender);
    }

    public function getMaterialAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? $this->material_ar : $this->material_en;
    }

    public function scopeForGender($query, ?string $gender)
    {
        if (! $gender) {
            return $query;
        }

        return $query->where(fn ($q) => $q->where('gender', $gender)->orWhere('gender', 'unisex'));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function sizeRank(?string $size): int
    {
        $order = ['xxs', 'xs', 's', 'm', 'l', 'xl', 'xxl', '2xl', '3xl', '4xl', '5xl'];
        $s = strtolower(trim((string) $size));
        $i = array_search($s, $order, true);
        if ($i !== false) {
            return $i;
        }

        return is_numeric($s) ? 100 + (int) $s : 500;
    }

    public static function makeSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
