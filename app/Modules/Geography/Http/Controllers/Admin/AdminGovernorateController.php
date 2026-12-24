<?php
namespace Modules\Geography\Http\Controllers\Admin;

use Modules\Admin\Http\Controllers\AdminBaseController;
use Modules\Geography\Http\Requests\{StoreGovernorateRequest, UpdateGovernorateRequest};
use Modules\Geography\Http\Resources\GovernorateResource;
use Modules\Geography\Models\Governorate;

class AdminGovernorateController extends AdminBaseController
{
    protected function model(): string { return Governorate::class; }
    protected function resource(): string { return GovernorateResource::class; }
    protected function storeRequest(): string { return StoreGovernorateRequest::class; }
    protected function updateRequest(): string { return UpdateGovernorateRequest::class; }
    protected function withCounts(): array    { return ['cities']; }
    protected function withRelations(): array { return ['country']; }
}