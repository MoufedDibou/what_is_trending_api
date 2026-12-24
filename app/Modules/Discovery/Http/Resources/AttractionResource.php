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
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'description_ar' => $this->description_ar,
            'description_en' => $this->description_en,
            'address' => $this->tr('address'),
            'phone' => $this->phone,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'is_published' => $this->is_published,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'images' => AttractionImageResource::collection($this->whenLoaded('images')),
            'location' => $this->whenLoaded('attractable', fn() => [
                'type' => class_basename($this->attractable),
                'slug' => $this->attractable->slug,
                'name' => $this->attractable->{app()->getLocale() === 'ar' ? 'name_ar' : 'name_en'}
                    ?? $this->attractable->name_ar,
            ]),
        ];
    }
}