<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProcessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'step' => 'nullable',
            'title' => 'nullable',
            'description' => 'nullable',
            'icon' => 'nullable',
            'order' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
