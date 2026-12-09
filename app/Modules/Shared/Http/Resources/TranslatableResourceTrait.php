<?php

namespace Modules\Shared\Http\Resources;

trait TranslatableResourceTrait
{
    /**
     * يعيد الحقل حسب اللغة الحالية، مع fallback للعربية.
     */
    protected function tr(string $field): ?string
    {
        $locale = app()->getLocale();
        return $this->resource->{$field . '_' . $locale}
            ?? $this->resource->{$field . '_ar'}
            ?? $this->resource->{$field . '_en'};
    }
}