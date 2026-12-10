<?php

namespace Modules\Discovery\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Modules\Discovery\Http\Resources\{AttractionResource, CategoryResource};
use Modules\Discovery\Models\{Attraction, Category};
use Modules\Geography\Services\{GeographyResolver, GeographyService};

class AttractionController extends Controller
{
    public function __construct(
        protected GeographyResolver $resolver,
        protected GeographyService $geoService,
    ) {}

    /**
     * GET /api/v1/{type}/{slug}/categories?empty=0
     * التبويبات المتاحة مع عدد المنتجات في كل تبويب.
     */
    public function categories(string $type, string $slug, Request $request)
    {
        $location = $this->resolver->resolve($type, $slug);
        $locale = app()->getLocale();
        $includeEmpty = $request->boolean('empty', false);

        $key = "api:{$locale}:categories:{$type}:{$slug}:" . ($includeEmpty ? 'all' : 'nonempty');

        $categories = Cache::remember($key, now()->addMinutes(30), function () use ($location, $includeEmpty) {
            $pairs = $this->geoService->descendantMorphPairsList($location);

            $query = Category::query()
                ->where('is_active', true)
                ->withCount(['attractions as attractions_count' => function ($q) use ($pairs) {
                    $q->published()->inMorphPairs($pairs);
                }])
                ->orderBy('sort_order');

            $categories = $query->get();

            return $includeEmpty
                ? $categories
                : $categories->filter(fn($c) => $c->attractions_count > 0)->values();
        });

        return CategoryResource::collection($categories);
    }

    /**
     * GET /api/v1/{type}/{slug}/attractions?category=food&page=1&per_page=15
     */
    public function index(string $type, string $slug, Request $request)
    {
        $location = $this->resolver->resolve($type, $slug);
        $locale = app()->getLocale();

        $categorySlug = $request->query('category');
        $page = (int) $request->query('page', 1);
        $perPage = min((int) $request->query('per_page', 15), 50);

        $key = "api:{$locale}:attractions:{$type}:{$slug}:cat=" . ($categorySlug ?: 'all')
            . ":p={$page}:pp={$perPage}";

        $paginator = Cache::remember($key, now()->addMinutes(30), function () use ($location, $categorySlug, $perPage) {
            $pairs = $this->geoService->descendantMorphPairsList($location);

            return Attraction::query()
                ->published()
                ->inMorphPairs($pairs)
                ->inCategory($categorySlug)
                ->with(['images', 'category'])
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate($perPage);
        });

        return AttractionResource::collection($paginator);
    }

    /**
     * GET /api/v1/attractions/{id}
     */
    public function show(int $id): AttractionResource
    {
        $locale = app()->getLocale();
        $key = "api:{$locale}:attraction:{$id}";

        $attraction = Cache::remember($key, now()->addMinutes(30), fn() =>
            Attraction::with(['images', 'category', 'attractable'])
                ->published()
                ->findOrFail($id)
        );

        return new AttractionResource($attraction);
    }
}