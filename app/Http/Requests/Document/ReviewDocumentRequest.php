<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class ReviewDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('documents.verify');
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:verified,revision_required,rejected'],
            'notes' => ['required_if:decision,revision_required,rejected', 'nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required_if' => 'Catatan wajib diisi apabila dokumen ditolak atau memerlukan perbaikan.',
        ];
    }
}
