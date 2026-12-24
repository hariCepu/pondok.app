<?php

namespace App\Policies;

use App\Models\User;

/**
 * Dasar kebijakan akses modul UKP.
 *
 * Menjamin:
 *  - admin / admin_kesehatan / kepala_bidang => akses penuh.
 *  - petugas UKP => dibatasi unit (unit_ukp_id).
 *  - petugas farmasi => hanya data stok/obat.
 */
abstract class UkpPolicy
{
    protected function userScopeUnit(?User $user): ?int
    {
        return $user?->unit_ukp_id;
    }

    /**
     * Apakah model beralih ke unit yang boleh diakses user.
     *
     * @param  object|null  $record  model berkolom unit_ukp_id
     */
    protected function unitDiizinkan(?User $user, ?object $record): bool
    {
        if ($user->isAdminKesehatan()) {
            return true;
        }

        $unitId = $this->userScopeUnit($user);
        if ($unitId === null) {
            return false;
        }

        // Untuk record yang berkaitan pasien, cek unit pasien-nya.
        $unit = $record->unit_ukp_id ?? $record->pasienKesehatan?->unit_ukp_id;

        return (int) $unit === (int) $unitId;
    }

    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdminKesehatan()) {
            return true;
        }

        return null;
    }
}
