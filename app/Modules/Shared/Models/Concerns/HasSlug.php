<?php

namespace Modules\Shared\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = static::uniqueSlug($model);
            }
        });
    }

    protected static function uniqueSlug($model): string
    {
        $source = $model->name_en ?? $model->title_en ?? 'item';
        $base = Str::slug($source) ?: 'item';
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}