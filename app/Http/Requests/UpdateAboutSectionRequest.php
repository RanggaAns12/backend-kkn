<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi','title' => 'sometimes|string|max:255', 'content' => 'sometimes|string', 'image' => 'nullable|image|max:2048'];
    }
}
