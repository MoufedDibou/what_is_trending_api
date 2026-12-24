<?php

namespace Modules\Geography\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Discovery\Models\Attraction;
use Modules\Shared\Models\Concerns\HasSlug;

class City extends Model
{
    use HasSlug;
    protected $fillable = [
        'governorate_id', 'name_ar', 'name_en', 'slug',
        'description_ar', 'description_en', 'latitude', 'longitude',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function villages(): HasMany
    {
        return $this->hasMany(Village::class)->orderBy('name_ar');
    }

    public function attractions(): MorphMany
    {
        return $this->morphMany(Attraction::class, 'attractable');
    }
}