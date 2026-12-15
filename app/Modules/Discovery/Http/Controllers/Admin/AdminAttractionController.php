<?php

namespace Modules\Discovery\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Modules\Admin\Http\Controllers\AdminBaseController;
use Modules\Discovery\Http\Requests\{StoreAttractionRequest, UpdateAttractionRequest};
use Modules\Discovery\Http\Resources\AttractionResource;
use Modules\Discovery\Models\Attraction;

class AdminAttractionController extends AdminBaseController
{
    protected function model(): string { return Attraction::class; }
    protected function resource(): string { return AttractionResource::class; }
    protected function storeRequest(): string { return StoreAttractionRequest::class; }
    protected function updateRequest(): string { return UpdateAttractionRequest::class; }

    public function index(Request $request)
    {
        $query = Attraction::query()->with(['category', 'images']);

        if ($request->filled('search')) {
            $s = $request->string('search')->toString();
            $query->where(fn($q) => $q
                ->where('title_ar', 'like', "%{$s}%")
                ->orWhere('title_en', 'like', "%{$s}%")
            );
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('attractable_type') && $request->filled('attractable_id')) {
            $query->where('attractable_type', $request->string('attractable_type'))
                  ->where('attractable_id', $request->integer('attractable_id'));
        }

        if ($request->filled('is_published')) {
            $query->where('is_published', $request->boolean('is_published'));
        }

        $perPage = min((int) $request->query('per_page', 20), 100);

        return AttractionResource::collection(
            $query->orderBy('sort_order')->orderByDesc('id')->paginate($perPage)
        );
    }
}