<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFeatureListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'service_id' => 'nullable',
            'title' => 'nullable',
            'description' => 'nullable',
            'icon' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
