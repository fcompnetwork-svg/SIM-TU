<?php

namespace App\Policies;

use App\Models\OfficialTravel;
use App\Models\User;

class SuratPerjalananDinasPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function view(User $user, OfficialTravel $officialTravel): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function update(User $user, OfficialTravel $officialTravel): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function approve(User $user, OfficialTravel $officialTravel): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu');
    }

    public function delete(User $user, OfficialTravel $officialTravel): bool
    {
        return $user->hasRole('admin_tu');
    }
}

