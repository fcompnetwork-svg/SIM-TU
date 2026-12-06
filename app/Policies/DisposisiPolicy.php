<?php

namespace App\Policies;

use App\Models\Disposition;
use App\Models\User;

class DisposisiPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu');
    }

    public function update(User $user, Disposition $disposition): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu');
    }

    public function updateStatus(User $user, Disposition $disposition): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }
}

