<?php

namespace Modules\Discovery\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Shared\Http\Resources\TranslatableResourceTrait;

class AttractionResource extends JsonResource
{
    use TranslatableResourceTrait;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,

            // الحقول المترجمة (للعرض)
            'title' => $this->tr('title'),
            'description' => $this->tr('description'),
            'address' => $this->tr('address'),

            // الحقول الخام (للنماذج)
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'description_ar' => $this->description_ar,
            'description_en' => $this->description_en,
            'address_ar' => $this->address_ar,
            'address_en' => $this->address_en,

            'phone' => $this->phone,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'is_published' => $this->is_published,
            'sort_order' => $this->sort_order,

            // polymorphic
            'attractable_type' => $this->attractable_type,
            'attractable_id' => $this->attractable_id,

            'category' => new CategoryResource($this->whenLoaded('category')),
            'images' => AttractionImageResource::collection($this->whenLoaded('images')),

            'location' => $this->whenLoaded('attractable', fn() => $this->attractable ? [
                'id' => $this->attractable->id,
                'type' => $this->attractable_type,
                'slug' => $this->attractable->slug,
                'name' => $this->attractable->{app()->getLocale() === 'ar' ? 'name_ar' : 'name_en'}
                    ?? $this->attractable->name_ar,
            ] : null),
        ];
    }
}