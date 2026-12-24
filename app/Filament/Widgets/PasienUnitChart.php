<?php

namespace App\Filament\Widgets;

use App\Models\UkpPasienKesehatan;
use App\Models\UkpUnit;
use Filament\Widgets\ChartWidget;

class PasienUnitChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected function getType(): string
    {
        return 'bar';
    }

    public function getHeading(): string
    {
        return 'Pasien per Unit UKP';
    }

    public function getDescription(): string
    {
        return 'Jumlah pasien aktif pada setiap unit UKP.';
    }

    protected function getData(): array
    {
        $units = UkpUnit::orderBy('nama')->get();

        $labels = $units->pluck('nama')->all();

        $data = $units->map(function (UkpUnit $unit) {
            return UkpPasienKesehatan::query()
                ->where('unit_ukp_id', $unit->id)
                ->where('status', 'aktif')
                ->count();
        })->all();

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah Pasien',
                    'data' => $data,
                    'backgroundColor' => ['#10b981', '#3b82f6', '#f59e0b', '#8b5cf6', '#ef4444', '#14b8a6'],
                ],
            ],
        ];
    }
}
