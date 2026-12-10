<?php

namespace Modules\Geography\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Modules\Geography\Http\Resources\{CountryResource, GovernorateResource, CityResource, VillageResource};
use Modules\Geography\Models\{Country, Governorate, City, Village};

class GeographyController extends Controller
{
    public function countries(): AnonymousResourceCollection
    {
        $locale = app()->getLocale();
        $key = "api:{$locale}:countries";

        $countries = Cache::remember($key, now()->addHour(), fn() =>
            Country::where('is_active', true)
                ->withCount('governorates')
                ->orderBy('name_' . $locale)
                ->get()
        );

        return CountryResource::collection($countries);
    }

    public function governoratesOf(string $countrySlug): AnonymousResourceCollection
    {
        $locale = app()->getLocale();
        $key = "api:{$locale}:governorates:{$countrySlug}";

        $governorates = Cache::remember($key, now()->addHour(), function () use ($countrySlug) {
            $country = Country::where('slug', $countrySlug)
                ->where('is_active', true)
                ->firstOrFail();
            return $country->governorates()
                ->where('is_active', true)
                ->withCount('cities')
                ->get();
        });

        return GovernorateResource::collection($governorates);
    }

    public function showGovernorate(string $slug): GovernorateResource
    {
        $locale = app()->getLocale();
        $key = "api:{$locale}:governorate:{$slug}";

        $gov = Cache::remember($key, now()->addHour(), fn() =>
            Governorate::where('slug', $slug)
                ->where('is_active', true)
                ->with('country')
                ->withCount('cities')
                ->firstOrFail()
        );

        return new GovernorateResource($gov);
    }

    public function citiesOf(string $governorateSlug): AnonymousResourceCollection
    {
        $locale = app()->getLocale();
        $key = "api:{$locale}:cities:{$governorateSlug}";

        $cities = Cache::remember($key, now()->addHour(), function () use ($governorateSlug) {
            $gov = Governorate::where('slug', $governorateSlug)
                ->where('is_active', true)
                ->firstOrFail();
            return $gov->cities()->where('is_active', true)->withCount('villages')->get();
        });

        return CityResource::collection($cities);
    }

    public function showCity(string $slug): CityResource
    {
        $locale = app()->getLocale();
        $key = "api:{$locale}:city:{$slug}";

        $city = Cache::remember($key, now()->addHour(), fn() =>
            City::where('slug', $slug)
                ->where('is_active', true)
                ->with('governorate.country')
                ->withCount('villages')
                ->firstOrFail()
        );

        return new CityResource($city);
    }

    public function villagesOf(string $citySlug): AnonymousResourceCollection
    {
        $locale = app()->getLocale();
        $key = "api:{$locale}:villages:{$citySlug}";

        $villages = Cache::remember($key, now()->addHour(), function () use ($citySlug) {
            $city = City::where('slug', $citySlug)
                ->where('is_active', true)
                ->firstOrFail();
            return $city->villages()->where('is_active', true)->get();
        });

        return VillageResource::collection($villages);
    }

    public function showVillage(string $slug): VillageResource
    {
        $locale = app()->getLocale();
        $key = "api:{$locale}:village:{$slug}";

        $village = Cache::remember($key, now()->addHour(), fn() =>
            Village::where('slug', $slug)
                ->where('is_active', true)
                ->with('city.governorate.country')
                ->firstOrFail()
        );

        return new VillageResource($village);
    }
}