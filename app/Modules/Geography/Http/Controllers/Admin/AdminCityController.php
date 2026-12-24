<?php
namespace Modules\Geography\Http\Controllers\Admin;

use Modules\Admin\Http\Controllers\AdminBaseController;
use Modules\Geography\Http\Requests\{StoreCityRequest, UpdateCityRequest};
use Modules\Geography\Http\Resources\CityResource;
use Modules\Geography\Models\City;

class AdminCityController extends AdminBaseController
{
    protected function model(): string { return City::class; }
    protected function resource(): string { return CityResource::class; }
    protected function storeRequest(): string { return StoreCityRequest::class; }
    protected function updateRequest(): string { return UpdateCityRequest::class; }
    protected function withCounts(): array    { return ['villages']; }
    protected function withRelations(): array { return ['governorate']; }
}