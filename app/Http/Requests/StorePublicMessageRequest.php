<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePublicMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Endpoint publik, semua boleh kirim
    }

    /**
     * Sanitasi Input (Pre-Validation) untuk mencegah Stored XSS
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => strip_tags($this->name),
            'subject' => $this->subject ? strip_tags($this->subject) : null,
            // Hilangkan tag HTML jahat (<script>, <iframe>) dari pesan pengunjung
            'message' => strip_tags($this->message), 
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // Validasi email lebih ketat dengan rfc dan pengecekan record DNS (opsional)
            'email' => ['required', 'email:rfc,dns', 'max:255'], 
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ];
    }
}
