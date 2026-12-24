<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\UkpPasienKesehatan;
use App\Models\UkpObat;
use App\Models\UkpPemeriksaan;
use App\Models\UkpRawatInap;
use App\Policies\UserPolicy;
use App\Policies\UkpPasienKesehatanPolicy;
use App\Policies\UkpObatPolicy;
use App\Policies\UkpPemeriksaanPolicy;
use App\Policies\UkpRawatInapPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /**
         * REGISTER POLICY MANUAL (AMAN UNTUK FILAMENT)
         */
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(UkpPasienKesehatan::class, UkpPasienKesehatanPolicy::class);
        Gate::policy(UkpObat::class, UkpObatPolicy::class);
        Gate::policy(UkpPemeriksaan::class, UkpPemeriksaanPolicy::class);
        Gate::policy(UkpRawatInap::class, UkpRawatInapPolicy::class);

        /**
         * OPTIONAL: GLOBAL ADMIN CHECK (FILAMENT + API)
         */
        Gate::define('is-admin', function (User $user) {
            return $user->role === 'admin';
        });
    }
}