<?php

namespace App\Policies;

use App\Models\UkpRawatInap;
use App\Models\User;

class UkpRawatInapPolicy extends UkpPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasMenuAccess('UkpRawatInapResource');
    }

    public function view(User $user, UkpRawatInap $inap): bool
    {
        return $this->unitDiizinkan($user, $inap);
    }

    public function create(User $user): bool
    {
        return $user->hasMenuAccess('UkpRawatInapResource');
    }

    public function update(User $user, UkpRawatInap $inap): bool
    {
        return $this->unitDiizinkan($user, $inap);
    }

    public function delete(User $user, UkpRawatInap $inap): bool
    {
        return $user->isKepalaBidangKesehatan() && $this->unitDiizinkan($user, $inap);
    }
}
