<?php

namespace Modules\Geography\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Shared\Http\Resources\TranslatableResourceTrait;

class GovernorateResource extends JsonResource
{
    use TranslatableResourceTrait;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'description_ar' => $this->description_ar,
            'description_en' => $this->description_en,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'is_active' => $this->is_active,
            'country' => new CountryResource($this->whenLoaded('country')),
            'cities_count' => $this->whenCounted('cities'),
            'cities' => CityResource::collection($this->whenLoaded('cities')),
        ];
    }
}