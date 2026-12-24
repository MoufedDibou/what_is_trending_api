<?php

namespace Modules\Geography\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Shared\Http\Resources\TranslatableResourceTrait;

class CountryResource extends JsonResource
{
    use TranslatableResourceTrait;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->tr('name'),
            'code' => $this->code,
            'is_active' => $this->is_active,
            'flag_url' => $this->flag_url,
            'governorates_count' => $this->whenCounted('governorates'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}