<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\DashboardKamarTamu;
use App\Filament\Pages\LaporanKamarTerisi;
use App\Http\Middleware\RedirectWaliFromAdmin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentAsset;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->passwordReset() // 👈 INI YANG BENAR (bukan authPasswordReset)
            ->colors([
                'primary' => Color::Green,
            ])
            ->brandLogo(asset('icons/logo.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('icons/favicon-32.png'))
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('18rem')
            ->collapsedSidebarWidth('4.75rem')
            ->maxContentWidth(Width::SevenExtraLarge)
            ->renderHook(PanelsRenderHook::HEAD_START, fn () => view('filament.partials.pwa-head'))
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn () => view('filament.partials.pwa-styles'))
            ->renderHook(PanelsRenderHook::TOPBAR_END, fn () => view('filament.partials.pwa-topbar'))
            ->renderHook(PanelsRenderHook::BODY_END, fn () => view('filament.partials.pwa-body'))
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
                DashboardKamarTamu::class,
                LaporanKamarTerisi::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                RedirectWaliFromAdmin::class,
                Authenticate::class,
            ]);
    }

    public function boot(): void
    {
        FilamentAsset::register([
            Css::make('santri-excel', resource_path('css/santri-excel.css')),
        ]);
    }
}
