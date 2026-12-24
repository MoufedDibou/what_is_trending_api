<?php

namespace Modules\Shared\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = static::generateUniqueSlug($model);
            }
        });
    }

    protected static function generateUniqueSlug($model): string
    {
        // الأولوية: name_en / title_en (لأنه ASCII آمن)
        // fallback: name_ar / title_ar → يُرمّز
        $source = $model->name_en
            ?? $model->title_en
            ?? $model->name_ar
            ?? $model->title_ar
            ?? 'item';

        $base = Str::slug($source) ?: 'item';

        // لو جاء slug فارغ بعد Str::slug (نص عربي بالكامل بدون إنجليزي)
        // نستخدم نوع الكيان + id مؤقت
        if ($base === 'item') {
            $base = strtolower(class_basename($model));
        }

        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}