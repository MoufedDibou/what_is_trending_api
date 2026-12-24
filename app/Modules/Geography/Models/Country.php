<?php

namespace Modules\Geography\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Discovery\Models\Attraction;
use Modules\Shared\Models\Concerns\HasSlug;

class Country extends Model
{ 
     use HasSlug;
    protected $fillable = ['code', 'name_ar', 'name_en', 'slug', 'flag_url', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function governorates(): HasMany
    {
        return $this->hasMany(Governorate::class);
    }

    public function attractions(): MorphMany
    {
        return $this->morphMany(Attraction::class, 'attractable');
    }
}