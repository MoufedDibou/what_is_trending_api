<?php

namespace Modules\Discovery\Http\Requests;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAttractionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $morphMap = array_keys(Relation::morphMap());

        return [
            'attractable_type' => ['sometimes', Rule::in($morphMap)],
            'attractable_id' => [
                'sometimes', 'integer',
                function ($attr, $value, $fail) {
                    $type = request('attractable_type') ?? $this->route('attraction')?->attractable_type;
                    if (!$type) return;
                    $class = Relation::getMorphedModel($type);
                    if (!$class || !$class::where('id', $value)->exists()) {
                        $fail(__('The selected location does not exist.'));
                    }
                },
            ],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'title_ar' => ['sometimes', 'string', 'max:255'],
            'title_en' => ['sometimes', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'address_ar' => ['nullable', 'string', 'max:500'],
            'address_en' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_published' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}