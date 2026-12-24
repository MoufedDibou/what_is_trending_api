<?php

namespace Modules\Discovery\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Shared\Models\Concerns\HasSlug;

class Category extends Model
{
    use HasSlug;
    protected $fillable = ['name_ar', 'name_en', 'slug', 'icon', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function attractions(): HasMany
    {
        return $this->hasMany(Attraction::class);
    }
}