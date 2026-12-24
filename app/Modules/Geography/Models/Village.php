<?php

namespace Modules\Geography\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Discovery\Models\Attraction;
use Modules\Shared\Models\Concerns\HasSlug;

class Village extends Model
{
    use HasSlug; 
    protected $fillable = [
        'city_id', 'name_ar', 'name_en', 'slug',
        'latitude', 'longitude', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function attractions(): MorphMany
    {
        return $this->morphMany(Attraction::class, 'attractable');
    }
}