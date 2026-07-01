<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'name' => 'nullable',
            'logo' => 'nullable',
            'website' => 'nullable',
            'order' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
