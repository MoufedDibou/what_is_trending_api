<?php

namespace Modules\Geography\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Discovery\Models\Attraction;
use Modules\Shared\Models\Concerns\HasSlug;

class Governorate extends Model
{
    use HasSlug;
    protected $fillable = [
        'country_id', 'name_ar', 'name_en', 'slug',
        'description_ar', 'description_en', 'latitude', 'longitude',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function cities(): HasMany
    {
        return $this->hasMany(City::class)->orderBy('sort_order');
    }

    public function attractions(): MorphMany
    {
        return $this->morphMany(Attraction::class, 'attractable');
    }
}