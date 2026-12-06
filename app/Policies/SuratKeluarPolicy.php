<?php

namespace App\Policies;

use App\Models\OutgoingLetter;
use App\Models\User;

class SuratKeluarPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function view(User $user, OutgoingLetter $outgoingLetter): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function update(User $user, OutgoingLetter $outgoingLetter): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function delete(User $user, OutgoingLetter $outgoingLetter): bool
    {
        return $user->hasRole('admin_tu');
    }
}

