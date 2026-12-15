<?php

namespace Modules\Discovery\Http\Requests;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttractionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $morphMap = array_keys(Relation::morphMap());

        return [
            'attractable_type' => ['required', Rule::in($morphMap)],
            'attractable_id' => [
                'required', 'integer',
                function ($attr, $value, $fail) {
                    $type = request('attractable_type');
                    $class = Relation::getMorphedModel($type);
                    if (!$class || !$class::where('id', $value)->exists()) {
                        $fail(__('The selected location does not exist.'));
                    }
                },
            ],
            'category_id' => ['required', 'exists:categories,id'],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'address_ar' => ['nullable', 'string', 'max:500'],
            'address_en' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}