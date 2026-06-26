<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHeroSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['title' => 'sometimes|string|max:255', 'subtitle' => 'nullable|string', 'image' => 'nullable|image|max:2048'];
    }
}