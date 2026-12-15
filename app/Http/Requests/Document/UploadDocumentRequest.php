<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class UploadDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policy checked in controller against target candidate
    }

    public function rules(): array
    {
        return [
            'document_type_id' => ['required', 'integer', 'exists:document_types,id'],
            'document_number' => ['nullable', 'string', 'max:80'],
            'issuing_authority' => ['nullable', 'string', 'max:150'],
            'issued_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issued_date'],
            'file' => [
                'required',
                'file',
                'max:5120', // 5 MB
                'mimes:pdf,jpg,jpeg,png',
                'mimetypes:application/pdf,image/jpeg,image/png',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.mimes' => 'File dokumen harus berformat PDF, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ];
    }
}
