<?php

namespace App\Policies;

use App\Models\UkpPasienKesehatan;
use App\Models\User;

class UkpPasienKesehatanPolicy extends UkpPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isPetugasFarmasi() || $user->hasMenuAccess('UkpPasienKesehatanResource');
    }

    public function view(User $user, UkpPasienKesehatan $pasien): bool
    {
        return $this->unitDiizinkan($user, $pasien);
    }

    public function create(User $user): bool
    {
        return $this->menuAkses($user);
    }

    public function update(User $user, UkpPasienKesehatan $pasien): bool
    {
        return $this->unitDiizinkan($user, $pasien);
    }

    public function delete(User $user, UkpPasienKesehatan $pasien): bool
    {
        return $user->isKepalaBidangKesehatan() && $this->unitDiizinkan($user, $pasien);
    }

    public function menuAkses(User $user): bool
    {
        return $user->hasMenuAccess('UkpPasienKesehatanResource');
    }
}
