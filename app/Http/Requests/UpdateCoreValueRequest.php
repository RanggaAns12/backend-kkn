<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCoreValueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable',
            'description' => 'nullable',
            'icon' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
