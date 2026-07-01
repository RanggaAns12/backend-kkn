<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class HeroSectionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Pastikan hanya user yang login (Admin) yang bisa mengakses
        return auth()->check();
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'headline' => $this->headline ? strip_tags($this->headline) : null,
            'headline_highlight' => $this->headline_highlight ? strip_tags($this->headline_highlight) : null,
            'sub_headline' => $this->sub_headline ? strip_tags($this->sub_headline) : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'headline' => ['required', 'string', 'max:255'],
            'headline_highlight' => ['nullable', 'string', 'max:255'],
            'sub_headline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_link' => ['nullable', 'string', 'max:255'],
            'button_secondary_text' => ['nullable', 'string', 'max:255'],
            'button_secondary_link' => ['nullable', 'string', 'max:255'],
            'features' => ['nullable', 'array'],
            'is_active' => ['boolean'],

            // Validasi Ketat untuk Gambar (Opsional jika video tidak ada)
            'image_path' => [
                'nullable',
                File::image()->max(5 * 1024), // Max 5MB
            ],

            // Validasi SANGAT KETAT untuk Video
            'video_path' => [
                'nullable',
                File::types(['mp4', 'webm']) // Cek Mime-Type dari bitstream, BUKAN dari ekstensi
                    ->max(20 * 1024),        // Max 20MB
            ],
        ];
    }

    /**
     * Custom pesan error bahasa Indonesia
     */
    public function messages(): array
    {
        return [
            'video_path.mimes' => 'Video harus berformat MP4 atau WebM yang valid.',
            'video_path.max' => 'Ukuran video tidak boleh lebih dari 20MB.',
        ];
    }
}
