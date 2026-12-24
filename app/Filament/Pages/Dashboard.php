<?php

namespace App\Filament\Pages;

use App\Filament\Resources\TamuRombongans\TamuRombonganResource;
use App\Filament\Resources\Tamus\TamuResource;
use App\Models\KamarTransaksi;
use App\Models\Tamu;
use App\Models\TamuRombongan;
use App\Support\MenuAccess;
use Closure;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Schema as DatabaseSchema;

class Dashboard extends BaseDashboard
{
    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                View::make('filament.partials.dashboard-overview')
                    ->viewData(['overview' => $this->getOverviewData()]),
                $this->getWidgetsContentComponent(),
            ]);
    }

    public function getOverviewData(): array
    {
        $user = auth()->user();
        $hour = (int) now()->format('H');
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        $quickActions = [];

        if (MenuAccess::can(TamuRombonganResource::class)) {
            $quickActions[] = [
                'label' => 'Penerimaan Tamu',
                'description' => 'Daftarkan tamu baru',
                'url' => TamuRombonganResource::getUrl('create'),
                'icon' => 'user-plus',
                'variant' => 'primary',
            ];
        }

        if (MenuAccess::can(TamuResource::class)) {
            $quickActions[] = [
                'label' => 'Data Tamu',
                'description' => 'Lihat kunjungan',
                'url' => TamuResource::getUrl('index'),
                'icon' => 'users',
                'variant' => 'light',
            ];
            $quickActions[] = [
                'label' => 'Scan QR',
                'description' => 'Pindai QR tamu',
                'url' => TamuResource::getUrl('scan'),
                'icon' => 'qr',
                'variant' => 'light',
            ];
        }

        if (DashboardKamarTamu::canAccess()) {
            $quickActions[] = [
                'label' => 'Kamar Tamu',
                'description' => 'Check-in & check-out',
                'url' => DashboardKamarTamu::getUrl(),
                'icon' => 'bed',
                'variant' => 'light',
            ];
        }

        if (LaporanKamarTerisi::canAccess()) {
            $quickActions[] = [
                'label' => 'Laporan Kamar',
                'description' => 'Kamar sedang terisi',
                'url' => LaporanKamarTerisi::getUrl(),
                'icon' => 'report',
                'variant' => 'light',
            ];
        }

        $role = $user?->role ? ucfirst(str_replace('_', ' ', $user->role)) : 'Pengguna';

        return [
            'appName' => config('app.name'),
            'userName' => $user?->name ?? 'Pengguna',
            'role' => $role,
            'greeting' => $greeting,
            'date' => now()->translatedFormat('l, d F Y'),
            'logoUrl' => asset('icons/icon-192.png'),
            'quickActions' => $quickActions,
            'stats' => [
                [
                    'label' => 'Tamu Hari Ini',
                    'value' => $this->safeCount('tamus', fn (): int => Tamu::query()->whereDate('tanggal_kunjungan', today())->count()),
                    'hint' => 'Kunjungan tercatat hari ini',
                    'icon' => 'users',
                    'tone' => 'green',
                ],
                [
                    'label' => 'Tamu Menginap',
                    'value' => $this->safeCount('tamus', fn (): int => Tamu::query()->where('status_menginap', true)->count()),
                    'hint' => 'Tamu pribadi berstatus menginap',
                    'icon' => 'home',
                    'tone' => 'blue',
                ],
                [
                    'label' => 'Rombongan Aktif',
                    'value' => $this->safeCount('tamu_rombongans', fn (): int => TamuRombongan::query()->whereIn('status_kunjungan', ['Masuk', 'Menginap'])->count()),
                    'hint' => 'Rombongan sedang berkunjung',
                    'icon' => 'group',
                    'tone' => 'amber',
                ],
                [
                    'label' => 'Kamar Terisi',
                    'value' => $this->safeCount('kamar_transaksis', fn (): int => KamarTransaksi::query()->where('status', KamarTransaksi::STATUS_AKTIF)->count()),
                    'hint' => 'Transaksi check-in aktif',
                    'icon' => 'bed',
                    'tone' => 'teal',
                ],
            ],
        ];
    }

    protected function safeCount(string $table, Closure $callback): int
    {
        try {
            if (! DatabaseSchema::hasTable($table)) {
                return 0;
            }

            return (int) $callback();
        } catch (\Throwable) {
            return 0;
        }
    }
}
