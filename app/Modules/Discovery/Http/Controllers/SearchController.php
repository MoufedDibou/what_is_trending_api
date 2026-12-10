<?php

namespace Modules\Discovery\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Modules\Discovery\Http\Resources\AttractionResource;
use Modules\Discovery\Models\Attraction;

class SearchController extends Controller
{
    /**
     * GET /api/v1/search?q=حلاوة&page=1&per_page=15
     *
     * بحث LIKE على العنوان والوصف باللغتين.
     * للمرحلة القادمة: يمكن استبداله بـ Laravel Scout + Meilisearch للأداء الأفضل والدعم الكامل للعربية.
     */
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        abort_if(mb_strlen($q) < 2, 422, 'Query must be at least 2 characters.');

        $page = (int) $request->query('page', 1);
        $perPage = min((int) $request->query('per_page', 15), 50);
        $locale = app()->getLocale();

        $key = "api:{$locale}:search:" . md5($q) . ":p={$page}:pp={$perPage}";

        $paginator = Cache::remember($key, now()->addMinutes(15), function () use ($q, $perPage) {
            $like = '%' . addcslashes($q, '%_\\') . '%';

            return Attraction::query()
                ->published()
                ->where(function ($query) use ($like) {
                    $query->where('title_ar', 'LIKE', $like)
                          ->orWhere('title_en', 'LIKE', $like)
                          ->orWhere('description_ar', 'LIKE', $like)
                          ->orWhere('description_en', 'LIKE', $like);
                })
                ->with(['images', 'category', 'attractable'])
                ->orderByDesc('id')
                ->paginate($perPage);
        });

        return AttractionResource::collection($paginator);
    }
}