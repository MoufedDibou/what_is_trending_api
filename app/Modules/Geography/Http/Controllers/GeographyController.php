<?php

namespace Modules\Geography\Http\Controllers;

use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controller;
use Modules\Geography\Http\Resources\{
    CityResource, CountryResource, GovernorateResource, VillageResource
};
use Modules\Geography\Models\{City, Country, Governorate, Village};

class GeographyController extends Controller
{
    public function countries(): AnonymousResourceCollection
    {
        $countries = Country::where('is_active', true)
            ->withCount('governorates')
            ->orderBy('name_' . app()->getLocale())
            ->get();

        return CountryResource::collection($countries);
    }

    public function governoratesOf(string $countrySlug): AnonymousResourceCollection
    {
        $country = Country::where('slug', $countrySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $governorates = $country->governorates()
            ->where('is_active', true)
            ->withCount('cities')
            ->orderBy('sort_order')
            ->get();

        return GovernorateResource::collection($governorates);
    }

    public function showGovernorate(string $slug): GovernorateResource
    {
        $gov = Governorate::where('slug', $slug)
            ->where('is_active', true)
            ->with('country')
            ->withCount('cities')
            ->firstOrFail();

        return new GovernorateResource($gov);
    }

    public function citiesOf(string $governorateSlug): AnonymousResourceCollection
    {
        $gov = Governorate::where('slug', $governorateSlug)
            ->where('is_active', true)
            ->firstOrFail();

        $cities = $gov->cities()
            ->where('is_active', true)
            ->withCount('villages')
            ->get();

        return CityResource::collection($cities);
    }

    public function showCity(string $slug): CityResource
    {
        $city = City::where('slug', $slug)
            ->where('is_active', true)
            ->with('governorate.country')
            ->withCount('villages')
            ->firstOrFail();

        return new CityResource($city);
    }

    public function villagesOf(string $citySlug): AnonymousResourceCollection
    {
        $city = City::where('slug', $citySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $villages = $city->villages()
            ->where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        return VillageResource::collection($villages);
    }

    public function showVillage(string $slug): VillageResource
    {
        $village = Village::where('slug', $slug)
            ->where('is_active', true)
            ->with('city.governorate.country')
            ->firstOrFail();

        return new VillageResource($village);
    }
}