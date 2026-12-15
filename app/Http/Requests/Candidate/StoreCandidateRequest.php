<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class StoreCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('candidates.create');
    }

    public function rules(): array
    {
        return [
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'full_name' => ['required', 'string', 'max:150'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'nationality_country_id' => ['required', 'integer', 'exists:countries,id'],
            'national_id' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone_primary' => ['required', 'string', 'max:32'],
            'placement_track_id' => ['required', 'integer', 'exists:placement_tracks,id'],
            'preferred_position_id' => ['nullable', 'integer', 'exists:job_positions,id'],
            'referral_source' => ['nullable', 'string', 'max:120'],
            'privacy_consent' => ['nullable', 'boolean'],
        ];
    }
}
