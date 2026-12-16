<?php

namespace Modules\Discovery\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttractionImageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,webp', 'max:4096'],
        ];
    }
}