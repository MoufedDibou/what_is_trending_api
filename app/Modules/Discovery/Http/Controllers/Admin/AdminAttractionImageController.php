<?php

namespace Modules\Discovery\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Discovery\Http\Requests\StoreAttractionImageRequest;
use Modules\Discovery\Http\Resources\AttractionImageResource;
use Modules\Discovery\Models\{Attraction, AttractionImage};

class AdminAttractionImageController extends Controller
{
    public function store(StoreAttractionImageRequest $request, Attraction $attraction)
    {
        $images = [];
        $hasExisting = $attraction->images()->exists();

        foreach ($request->file('images') as $i => $file) {
            $path = $file->store("attractions/{$attraction->id}", 'public');

            $images[] = $attraction->images()->create([
                'path' => $path,
                'is_primary' => !$hasExisting && $i === 0,
                'sort_order' => ($attraction->images()->max('sort_order') ?? 0) + $i + 1,
            ]);
        }

        return AttractionImageResource::collection($images)->response()->setStatusCode(201);
    }

    public function destroy(Attraction $attraction, AttractionImage $image)
    {
        abort_unless($image->attraction_id === $attraction->id, 404);

        Storage::disk('public')->delete($image->path);
        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $attraction->images()->orderBy('sort_order')->first()?->update(['is_primary' => true]);
        }

        return response()->noContent();
    }

    public function setPrimary(Attraction $attraction, AttractionImage $image)
    {
        abort_unless($image->attraction_id === $attraction->id, 404);

        $attraction->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return new AttractionImageResource($image->fresh());
    }
}