<?php

namespace Modules\Discovery\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttractionImage extends Model
{
    protected $fillable = ['attraction_id', 'path', 'is_primary', 'sort_order'];

    protected $casts = ['is_primary' => 'boolean'];

    public function attraction(): BelongsTo
    {
        return $this->belongsTo(Attraction::class);
    }
}