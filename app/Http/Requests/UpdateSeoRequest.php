<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'page' => 'nullable',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
            'keywords' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
