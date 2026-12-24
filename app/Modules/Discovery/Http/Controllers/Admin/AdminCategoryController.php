<?php
namespace Modules\Discovery\Http\Controllers\Admin;

use Modules\Admin\Http\Controllers\AdminBaseController;
use Modules\Discovery\Http\Requests\{StoreCategoryRequest, UpdateCategoryRequest};
use Modules\Discovery\Http\Resources\CategoryResource;
use Modules\Discovery\Models\Category;

class AdminCategoryController extends AdminBaseController
{
    protected function model(): string { return Category::class; }
    protected function resource(): string { return CategoryResource::class; }
    protected function storeRequest(): string { return StoreCategoryRequest::class; }
    protected function updateRequest(): string { return UpdateCategoryRequest::class; }
    protected function withCounts(): array    { return ['attractions']; }
}