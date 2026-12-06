<?php

namespace App\Policies;

use App\Models\User;

class BhpPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function view(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function createTransaction(User $user): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function stockOpname(User $user): bool
    {
        return $user->hasRole('admin_tu');
    }

    public function delete(User $user): bool
    {
        return $user->hasRole('admin_tu');
    }
}

