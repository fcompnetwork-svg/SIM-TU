<?php

namespace App\Policies;

use App\Models\GeneralLetter;
use App\Models\User;

class SuratUmumPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function view(User $user, GeneralLetter $generalLetter): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function update(User $user, GeneralLetter $generalLetter): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function delete(User $user, GeneralLetter $generalLetter): bool
    {
        return $user->hasRole('admin_tu');
    }
}

