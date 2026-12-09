<?php

namespace Modules\Geography\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Modules\Geography\Models\{Country, City, Governorate, Village};

class GeographyService
{
    /**
     * يعيد مجموعات IDs للأحفاد + الكيان نفسه، جاهزة لاستخدامها كفلتر polymorphic.
     * الهيكل: ['governorate' => [...], 'city' => [...], 'village' => [...]]
     */
    public function descendantMorphPairs(Model $location): array
    {
        $cacheKey = "geo:descendants:{$location->getMorphClass()}:{$location->id}";

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($location) {
            return $this->computeDescendantIds($location);
        });
    }

    protected function computeDescendantIds(Model $location): array
    {
        $pairs = [
            'governorate' => [],
            'city' => [],
            'village' => [],
        ];

        if ($location instanceof Country) {
            $pairs['governorate'] = Governorate::where('country_id', $location->id)
                ->pluck('id')->all();
            $pairs['city'] = City::whereIn('governorate_id', $pairs['governorate'])
                ->pluck('id')->all();
            $pairs['village'] = Village::whereIn('city_id', $pairs['city'])
                ->pluck('id')->all();
        } elseif ($location instanceof Governorate) {
            $pairs['city'] = City::where('governorate_id', $location->id)
                ->pluck('id')->all();
            $pairs['village'] = Village::whereIn('city_id', $pairs['city'])
                ->pluck('id')->all();
        } elseif ($location instanceof City) {
            $pairs['village'] = Village::where('city_id', $location->id)
                ->pluck('id')->all();
        }

        // أضف الكيان نفسه كـ "مباشر"
        $pairs[$location->getMorphClass()][] = $location->id;

        return $pairs;
    }

    /**
     * يحوّل المصفوفة إلى قائمة أزواج {type, id} جاهزة للحقن في الاستعلام.
     */
    public function descendantMorphPairsList(Model $location): array
    {
        $pairs = $this->descendantMorphPairs($location);
        $result = [];
        foreach ($pairs as $type => $ids) {
            foreach ($ids as $id) {
                $result[] = ['type' => $type, 'id' => $id];
            }
        }
        return $result;
    }
}