<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeoServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_id' => 'nullable',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
