<?php

namespace App\Support;

use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use ReflectionClass;

/**
 * Helper akses menu panel /admin per-user.
 *
 * Dipanggil dari `canViewAny()` (Resource) dan `canAccess()` (Page).
 * Kunci menu = nama class Resource/Page tanpa namespace (contoh: `SantriResource`).
 */
class MenuAccess
{
    /**
     * Apakah user saat ini boleh mengakses menu dengan class ini.
     */
    public static function can(string $menuClassName): bool
    {
        $user = static::user();

        if (! $user) {
            return false;
        }

        if (! method_exists($user, 'hasMenuAccess')) {
            return false;
        }

        return $user->hasMenuAccess(static::menuKey($menuClassName));
    }

    /**
     * Kunci menu dari nama class (ambil bagian terakhir, mis. `App\...\SantriResource` -> `SantriResource`).
     */
    public static function menuKey(string $className): string
    {
        return (new ReflectionClass($className))->getShortName();
    }

    /**
     * User yang sedang login di panel.
     */
    protected static function user(): ?Authenticatable
    {
        if (Filament::getCurrentPanel()) {
            return Filament::auth()->user();
        }

        return auth()->user();
    }
}
