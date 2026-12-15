<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\User;

class CandidateDocumentPolicy
{
    public function upload(User $user, Candidate $candidate): bool
    {
        if ($user->isCandidate()) {
            return $candidate->user_id === $user->id;
        }

        if (! $user->hasPermission('documents.upload')) {
            return false;
        }

        return $user->hasGlobalAccess() || $candidate->branch_id === $user->branch_id;
    }

    public function verify(User $user, CandidateDocument $document): bool
    {
        if ($user->isCandidate() || ! $user->hasPermission('documents.verify')) {
            return false;
        }

        return $user->hasGlobalAccess() || $document->candidate->branch_id === $user->branch_id;
    }

    public function download(User $user, CandidateDocument $document): bool
    {
        if ($user->isCandidate()) {
            return $document->candidate->user_id === $user->id;
        }

        if (! $user->hasPermission('documents.download')) {
            return false;
        }

        return $user->hasGlobalAccess() || $document->candidate->branch_id === $user->branch_id;
    }

    public function viewUnmasked(User $user, CandidateDocument $document): bool
    {
        if ($user->isCandidate()) {
            return $document->candidate->user_id === $user->id;
        }

        if (! $user->hasPermission('documents.view_unmasked')) {
            return false;
        }

        return $user->hasGlobalAccess() || $document->candidate->branch_id === $user->branch_id;
    }
}
