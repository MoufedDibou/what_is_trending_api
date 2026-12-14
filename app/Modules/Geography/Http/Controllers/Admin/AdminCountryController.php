<?php
namespace Modules\Geography\Http\Controllers\Admin;

use Modules\Admin\Http\Controllers\AdminBaseController;
use Modules\Geography\Http\Requests\{StoreCountryRequest, UpdateCountryRequest};
use Modules\Geography\Http\Resources\CountryResource;
use Modules\Geography\Models\Country;

class AdminCountryController extends AdminBaseController
{
    protected function model(): string { return Country::class; }
    protected function resource(): string { return CountryResource::class; }
    protected function storeRequest(): string { return StoreCountryRequest::class; }
    protected function updateRequest(): string { return UpdateCountryRequest::class; }
}