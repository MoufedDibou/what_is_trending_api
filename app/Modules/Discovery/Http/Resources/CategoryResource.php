<?php

namespace Modules\Discovery\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Shared\Http\Resources\TranslatableResourceTrait;

class CategoryResource extends JsonResource
{
    use TranslatableResourceTrait;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'is_active' => $this->is_active,
            'icon' => $this->icon,
            'attractions_count' => $this->when(isset($this->attractions_count), fn() => (int) $this->attractions_count),
            'sort_order' => $this->sort_order,
        ];
    }
}