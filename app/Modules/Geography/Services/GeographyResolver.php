<?php

namespace Modules\Geography\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Geography\Models\{Country, City, Governorate, Village};

class GeographyResolver
{
    protected array $map = [
        'countries' => Country::class,
        'governorates' => Governorate::class,
        'cities' => City::class,
        'villages' => Village::class,
    ];

    public function resolve(string $type, string $slug): Model
    {
        $plural = match ($type) {
            'country' => 'countries',
            'governorate' => 'governorates',
            'city' => 'cities',
            'village' => 'villages',
            default => null,
        };

        if (!$plural || !isset($this->map[$plural])) {
            throw new ModelNotFoundException("Unknown geography type: {$type}");
        }

        return $this->map[$plural]::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }
}