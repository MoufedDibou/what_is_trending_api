<?php

namespace Modules\Geography\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCountryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('country');

        return [
            'code' => ['sometimes', 'string'],
            'name_ar' => ['sometimes', 'string', 'max:255'],
            'name_en' => ['sometimes', 'string', 'max:255'],
            'slug' => ['sometimes', 'string', 'max:255', 'regex:/^[a-z0-9\-]+$/', "unique:countries,slug,{$id}"],
            'flag_url' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}