<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFooterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'logo' => 'nullable',
            'copyright' => 'nullable',
            'description' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
