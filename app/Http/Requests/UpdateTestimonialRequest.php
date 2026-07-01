<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTestimonialRequest extends FormRequest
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
            'position' => 'nullable',
            'company' => 'nullable',
            'photo' => 'nullable',
            'rating' => 'nullable',
            'comment' => 'nullable',
            'order' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
