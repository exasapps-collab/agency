<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class CandidateRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone_primary' => ['required', 'string', 'max:32'],
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'nationality_country_id' => ['required', 'integer', 'exists:countries,id'],
            'placement_track_id' => ['required', 'integer', 'exists:placement_tracks,id'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'privacy_consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'privacy_consent.accepted' => 'Anda wajib menyetujui kebijakan pemrosesan data pribadi untuk mendaftar.',
        ];
    }
}
