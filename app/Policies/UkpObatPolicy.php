<?php

namespace App\Policies;

use App\Models\UkpObat;
use App\Models\User;

class UkpObatPolicy extends UkpPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isPetugasFarmasi() || $user->hasMenuAccess('UkpObatResource');
    }

    public function view(User $user, UkpObat $obat): bool
    {
        return $user->isPetugasFarmasi() || $this->unitDiizinkan($user, $obat);
    }

    public function create(User $user): bool
    {
        return $user->isPetugasFarmasi() || $user->hasMenuAccess('UkpObatResource');
    }

    public function update(User $user, UkpObat $obat): bool
    {
        return $user->isPetugasFarmasi() || $this->unitDiizinkan($user, $obat);
    }

    public function delete(User $user, UkpObat $obat): bool
    {
        return $user->isKepalaBidangKesehatan();
    }
}
