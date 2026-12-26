<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Routing\Controller;

abstract class AdminBaseController extends Controller
{
    abstract protected function model(): string;
    abstract protected function resource(): string;
    abstract protected function storeRequest(): string;
    abstract protected function updateRequest(): string;
    protected function withCounts(): array   { return []; }
    protected function withRelations(): array { return []; }

    public function index(Request $request)
    {
        $query = $this->model()::query();

        if ($counts = $this->withCounts())  $query->withCount($counts);
        if ($rels   = $this->withRelations()) $query->with($rels);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(fn($q) => $q
                ->where('name_ar', 'like', "%{$search}%")
                ->orWhere('name_en', 'like', "%{$search}%")
                // ->orWhere('title_ar', 'like', "%{$search}%")
                // ->orWhere('title_en', 'like', "%{$search}%")
            );
        }

        foreach ($request->only([
            'governorate_id', 'city_id', 'country_id',
            'category_id', 'is_active', 'is_published',
        ]) as $field => $value) {
            if ($value !== null && $value !== '') {
                $query->where($field, $value);
            }
        }

        $perPage = min((int) $request->query('per_page', 20), 100);

        return $this->resource()::collection(
            $query->orderByDesc('id')->paginate($perPage)
        );
    }

    public function store()
    {
        $model = $this->model()::create(app($this->storeRequest())->validated());

        return (new ($this->resource())($model->fresh()))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id)
    {
        return new ($this->resource())($this->model()::findOrFail($id));
    }

    public function update(int $id)
    {
        $model = $this->model()::findOrFail($id);
        $model->update(app($this->updateRequest())->validated());

        return new ($this->resource())($model->fresh());
    }

    public function destroy(int $id)
    {
        $this->model()::findOrFail($id)->delete();

        return response()->noContent();
    }
}