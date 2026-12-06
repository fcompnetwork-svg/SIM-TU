<?php

namespace App\Policies;

use App\Models\IncomingLetter;
use App\Models\User;

class SuratMasukPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function view(User $user, IncomingLetter $incomingLetter): bool
    {
        if ($incomingLetter->sifat === 'Rahasia') {
            return $user->hasRole('kepala_sekolah', 'admin_tu');
        }

        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function update(User $user, IncomingLetter $incomingLetter): bool
    {
        if ($incomingLetter->sifat === 'Rahasia') {
            return $user->hasRole('admin_tu');
        }

        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function delete(User $user, IncomingLetter $incomingLetter): bool
    {
        return $user->hasRole('admin_tu');
    }
}

