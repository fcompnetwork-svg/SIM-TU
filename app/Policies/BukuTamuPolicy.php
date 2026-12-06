<?php

namespace App\Policies;

use App\Models\Guest;
use App\Models\User;

class BukuTamuPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu', 'piket');
    }

    public function checkout(User $user, Guest $guest): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu', 'piket');
    }

    public function update(User $user, Guest $guest): bool
    {
        return $user->hasRole('admin_tu');
    }

    public function delete(User $user, Guest $guest): bool
    {
        return $user->hasRole('admin_tu');
    }
}

