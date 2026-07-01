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
            'company' => $this->company ? strip_tags($this->company) : null,
            'phone' => $this->phone ? strip_tags($this->phone) : null,
            'service_type' => $this->service_type ? strip_tags($this->service_type) : null,
            'subject' => $this->subject ? strip_tags($this->subject) : null,
            'message' => strip_tags($this->message),
        ]);
    }

    public function rules(): array
    {
        return [
            'theme' => 'nullable|string|in:fabrikasi,renovasi',
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'service_type' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,zip,dwg,dxf'],
        ];
    }
}
