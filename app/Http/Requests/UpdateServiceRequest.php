<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'short_description' => ['sometimes', 'required', 'string'],
            'detailed_description' => ['sometimes', 'required', 'string'],
            'icon_or_image_path' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
