<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaLibraryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'folder_id' => 'nullable',
            'file_name' => 'nullable',
            'file_path' => 'nullable',
            'mime_type' => 'nullable',
            'size' => 'nullable',
            'status' => 'nullable',
        ];
    }
}
