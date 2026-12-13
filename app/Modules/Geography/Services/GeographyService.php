<?php

namespace Modules\Geography\Services;

use Illuminate\Database\Eloquent\Model;
use Modules\Geography\Models\{City, Country, Governorate, Village};

class GeographyService
{
    /**
     * يعيد قائمة أزواج {type, id} تشمل الكيان نفسه وكل أحفاده.
     */
    public function descendantMorphPairsList(Model $location): array
    {
        $pairs = $this->computeDescendantIds($location);

        $result = [];
        foreach ($pairs as $type => $ids) {
            foreach ($ids as $id) {
                $result[] = ['type' => $type, 'id' => $id];
            }
        }

        return $result;
    }

    protected function computeDescendantIds(Model $location): array
    {
        $pairs = ['governorate' => [], 'city' => [], 'village' => []];

        if ($location instanceof Country) {
            $pairs['governorate'] = Governorate::where('country_id', $location->id)->pluck('id')->all();
            $pairs['city'] = City::whereIn('governorate_id', $pairs['governorate'])->pluck('id')->all();
            $pairs['village'] = Village::whereIn('city_id', $pairs['city'])->pluck('id')->all();
        } elseif ($location instanceof Governorate) {
            $pairs['city'] = City::where('governorate_id', $location->id)->pluck('id')->all();
            $pairs['village'] = Village::whereIn('city_id', $pairs['city'])->pluck('id')->all();
        } elseif ($location instanceof City) {
            $pairs['village'] = Village::where('city_id', $location->id)->pluck('id')->all();
        }

        $pairs[$location->getMorphClass()][] = $location->id;

        return $pairs;
    }
}