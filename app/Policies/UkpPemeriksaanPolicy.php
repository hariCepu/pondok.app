<?php

namespace App\Policies;

use App\Models\UkpPemeriksaan;
use App\Models\User;

class UkpPemeriksaanPolicy extends UkpPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasMenuAccess('UkpPemeriksaanResource');
    }

    public function view(User $user, UkpPemeriksaan $pemeriksaan): bool
    {
        return $this->unitDiizinkan($user, $pemeriksaan);
    }

    public function create(User $user): bool
    {
        return $user->hasMenuAccess('UkpPemeriksaanResource');
    }

    public function update(User $user, UkpPemeriksaan $pemeriksaan): bool
    {
        return $this->unitDiizinkan($user, $pemeriksaan);
    }

    public function delete(User $user, UkpPemeriksaan $pemeriksaan): bool
    {
        return $user->isKepalaBidangKesehatan() && $this->unitDiizinkan($user, $pemeriksaan);
    }
}
