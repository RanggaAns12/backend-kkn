<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNavigationMenuRequest extends FormRequest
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
            'url' => 'nullable',
            'parent_id' => 'nullable',
            'order' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
