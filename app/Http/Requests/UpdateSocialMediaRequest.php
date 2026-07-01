<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSocialMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'platform' => 'nullable',
            'url' => 'nullable',
            'icon' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
