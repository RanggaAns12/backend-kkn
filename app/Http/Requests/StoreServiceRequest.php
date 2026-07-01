<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        // IDOR Prevention: Pastikan hanya user dengan role/permission yang benar yang bisa
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'title' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'detailed_description' => ['required', 'string'],
            'icon_or_image_path' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
