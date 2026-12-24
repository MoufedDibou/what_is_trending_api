<?php
namespace Modules\Geography\Http\Controllers\Admin;

use Modules\Admin\Http\Controllers\AdminBaseController;
use Modules\Geography\Http\Requests\{StoreVillageRequest, UpdateVillageRequest};
use Modules\Geography\Http\Resources\VillageResource;
use Modules\Geography\Models\Village;

class AdminVillageController extends AdminBaseController
{
    protected function model(): string { return Village::class; }
    protected function resource(): string { return VillageResource::class; }
    protected function storeRequest(): string { return StoreVillageRequest::class; }
    protected function updateRequest(): string { return UpdateVillageRequest::class; }
    protected function withRelations(): array { return ['city']; }
}