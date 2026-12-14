<?php

namespace Modules\Discovery\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Modules\Shared\Models\Concerns\HasSlug;

class Attraction extends Model
{
    use SoftDeletes, HasSlug;

    protected $fillable = [
        'attractable_type', 'attractable_id', 'category_id',
        'title_ar', 'title_en', 'description_ar', 'description_en',
        'address_ar', 'address_en', 'phone', 'latitude', 'longitude',
        'is_published', 'sort_order',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function attractable(): MorphTo
    {
        return $this->morphTo();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(AttractionImage::class)->orderBy('sort_order');
    }


    public function scopePublished(Builder $query): Builder
{
    return $query->where('is_published', true);
}

public function scopeInCategory(Builder $query, ?string $categorySlug): Builder
{
    if (!$categorySlug) {
        return $query;
    }
    return $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
}

/**
 * يفلتر المنتجات التي تنتمي لهذا الكيان أو أي من أحفاده.
 */
public function scopeInMorphPairs(Builder $query, array $pairs): Builder
{
    if (empty($pairs)) {
        return $query->whereRaw('1 = 0');
    }
    return $query->where(function ($q) use ($pairs) {
        foreach ($pairs as ['type' => $type, 'id' => $id]) {
            $q->orWhere(function ($inner) use ($type, $id) {
                $inner->where('attractable_type', $type)
                      ->where('attractable_id', $id);
            });
        }
    });
}


}