<?php

namespace Modules\Discovery\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Discovery\Http\Resources\AttractionResource;
use Modules\Discovery\Models\Attraction;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        abort_if(mb_strlen($q) < 2, 422, 'Query must be at least 2 characters.');

        $perPage = min((int) $request->query('per_page', 15), 50);
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $paginator = Attraction::query()
            ->published()
            ->where(fn($qq) => $qq
                ->where('title_ar', 'LIKE', $like)
                ->orWhere('title_en', 'LIKE', $like)
                ->orWhere('description_ar', 'LIKE', $like)
                ->orWhere('description_en', 'LIKE', $like)
            )
            ->with(['images', 'category', 'attractable'])
            ->orderByDesc('id')
            ->paginate($perPage);

        return AttractionResource::collection($paginator);
    }
}