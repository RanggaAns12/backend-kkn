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
            'platform' => 'nullable',
            'url' => 'nullable',
            'icon' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
