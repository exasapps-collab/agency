<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\User;

class CandidatePolicy
{
    public function view(User $user, Candidate $candidate): bool
    {
        if ($user->isCandidate()) {
            return $candidate->user_id === $user->id;
        }

        if (! $user->hasPermission('candidates.view')) {
            return false;
        }

        return $user->hasGlobalAccess() || $candidate->branch_id === $user->branch_id;
    }

    public function update(User $user, Candidate $candidate): bool
    {
        if ($user->isCandidate()) {
            return $candidate->user_id === $user->id;
        }

        if (! $user->hasPermission('candidates.update')) {
            return false;
        }

        return $user->hasGlobalAccess() || $candidate->branch_id === $user->branch_id;
    }

    public function manageNotes(User $user, Candidate $candidate): bool
    {
        if ($user->isCandidate() || ! $user->hasPermission('candidates.notes.manage')) {
            return false;
        }

        return $user->hasGlobalAccess() || $candidate->branch_id === $user->branch_id;
    }
}
