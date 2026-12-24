<?php

namespace App\Models;

use Filament\Auth\Notifications\ResetPassword;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'menu_permissions',
        'unit_ukp_id',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'menu_permissions' => 'array',
        ];
    }

    /**
     * Kirim notifikasi reset password menggunakan link panel Filament
     * (bukan route('password.reset') Laravel yang tidak terdaftar di project ini).
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $notification = app(ResetPassword::class, ['token' => $token]);
        $notification->url = Filament::getResetPasswordUrl($token, $this);

        $this->notify($notification);
    }

    /**
     * Wali dapat terhubung ke satu / banyak santri.
     */
    public function santris()
    {
        return $this->belongsToMany(Santri::class, 'user_santri')
            ->withPivot(['hubungan', 'is_primary'])
            ->withTimestamps();
    }

    public function santriPivots()
    {
        return $this->hasMany(UserSantri::class);
    }

    public function izins()
    {
        return $this->hasMany(Izin::class);
    }

    public function notifikasiWalis()
    {
        return $this->hasMany(NotifikasiWali::class);
    }

    public function isWali(): bool
    {
        return $this->role === 'wali';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function unitUkp()
    {
        return $this->belongsTo(UkpUnit::class, 'unit_ukp_id');
    }

    public function isAdminKesehatan(): bool
    {
        return in_array($this->role, ['admin', 'admin_kesehatan', 'kepala_bidang_kesehatan'], true);
    }

    public function isKepalaBidangKesehatan(): bool
    {
        return in_array($this->role, ['admin', 'kepala_bidang_kesehatan'], true);
    }

    public function isPetugasFarmasi(): bool
    {
        return in_array($this->role, ['admin', 'admin_kesehatan', 'kepala_bidang_kesehatan', 'petugas_farmasi'], true);
    }

    public function isPetugasEvent(): bool
    {
        return in_array($this->role, ['admin', 'admin_kesehatan', 'kepala_bidang_kesehatan', 'petugas_ukp_event'], true);
    }

    /**
     * ID unit UKP yang boleh diakses user (nullable = semua unit).
     */
    public function ukpUnitIds(): array
    {
        if ($this->unit_ukp_id) {
            return [$this->unit_ukp_id];
        }

        return [];
    }

    /**
     * Daftar kunci menu yang boleh diakses user ini.
     */
    public function menuPermissionKeys(): array
    {
        return $this->menu_permissions ?? [];
    }

    /**
     * Apakah user boleh mengakses menu (Resource/Page) tertentu.
     * - admin => semua (kecuali role ini tidak relevan di sini).
     * - selain admin => hanya bila ada di menu_permissions & bukan menu admin_only.
     */
    public function hasMenuAccess(string $menuKey): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return in_array($menuKey, $this->menuPermissionKeys(), true)
            && ! in_array($menuKey, config('roles.admin_only', []), true);
    }

    /**
     * Apakah user boleh masuk panel /admin.
     * - admin => ya.
     * - wali  => tidak (wali memakai portal /portal).
     * - lainnya => hanya bila punya minimal satu menu yang diizinkan.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($this->isWali()) {
            return false;
        }

        return count($this->menuPermissionKeys()) > 0;
    }

    /**
     * ID santri yang sah diakses user (aman untuk query scoping).
     */
    public function santriIds(): array
    {
        return $this->santris()->pluck('santris.id')->all();
    }
}
