<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('project');

        return [
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug,'.$id,
            'category' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'client' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'summary' => 'nullable|string',
            'cta_text' => 'nullable|string|max:255',
            'cta_link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'description' => 'nullable|string',
            'before_image' => 'nullable|string',
            'after_image' => 'nullable|string',
            'is_featured' => 'boolean',
            'status' => 'sometimes|required|string|in:draft,published',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'galleries' => 'nullable|array',
            'galleries.*.id' => 'nullable|integer',
            'galleries.*.image' => 'required_with:galleries|string',
            'galleries.*.alt_text' => 'nullable|string|max:255',
            'galleries.*.caption' => 'nullable|string|max:255',
        ];
    }
}
