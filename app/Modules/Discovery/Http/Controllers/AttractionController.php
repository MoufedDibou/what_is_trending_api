<?php

namespace Modules\Discovery\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Discovery\Http\Resources\{AttractionResource, CategoryResource};
use Modules\Discovery\Models\{Attraction, Category};
use Modules\Geography\Services\{GeographyResolver, GeographyService};

class AttractionController extends Controller
{
    public function __construct(
        protected GeographyResolver $resolver,
        protected GeographyService $geoService,
    ) {}

    public function categories(string $type, string $slug, Request $request)
    {
        $location = $this->resolver->resolve($type, $slug);
        $includeEmpty = $request->boolean('empty', false);

        $pairs = $this->geoService->descendantMorphPairsList($location);

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['attractions as attractions_count' => function ($q) use ($pairs) {
                $q->published()->inMorphPairs($pairs);
            }])
            ->orderBy('sort_order')
            ->get();

        if (!$includeEmpty) {
            $categories = $categories
                ->filter(fn($c) => $c->attractions_count > 0)
                ->values();
        }

        return CategoryResource::collection($categories);
    }

    public function index(string $type, string $slug, Request $request)
    {
        $location = $this->resolver->resolve($type, $slug);
        $categorySlug = $request->query('category');
        $perPage = min((int) $request->query('per_page', 15), 50);

        $pairs = $this->geoService->descendantMorphPairsList($location);

        $paginator = Attraction::query()
            ->published()
            ->inMorphPairs($pairs)
            ->inCategory($categorySlug)
            ->with(['images', 'category'])
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate($perPage);

        return AttractionResource::collection($paginator);
    }

    public function show(int $id): AttractionResource
    {
        $attraction = Attraction::with(['images', 'category', 'attractable'])
            ->published()
            ->findOrFail($id);

        return new AttractionResource($attraction);
    }
}