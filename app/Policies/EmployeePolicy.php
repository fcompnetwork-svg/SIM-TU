<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('kepala_sekolah', 'admin_tu', 'staf_tu');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->hasRole('admin_tu', 'staf_tu');
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->hasRole('admin_tu');
    }
}

