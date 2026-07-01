<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'category_id' => 'nullable',
            'title' => 'nullable',
            'slug' => 'nullable',
            'thumbnail' => 'nullable',
            'banner' => 'nullable',
            'content' => 'nullable',
            'excerpt' => 'nullable',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
            'author_id' => 'nullable',
            'publish_date' => 'nullable',
            'status' => 'nullable',
            'is_featured' => 'nullable',
            'reading_time' => 'nullable',
            'views' => 'nullable',
        ];
    }
}
