<?php

namespace App\Filament\Widgets;

use App\Models\Santri;
use Filament\Widgets\ChartWidget;

class LaporanSantriStatusChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected function getType(): string
    {
        return 'doughnut';
    }

    public function getHeading(): string
    {
        return 'Distribusi Santri per Status';
    }

    public function getDescription(): string
    {
        return 'Perbandingan jumlah santri pada setiap status.';
    }

    protected function getData(): array
    {
        $grouped = Santri::query()
            ->selectRaw('statuses.nama as nama, count(*) as total')
            ->join('statuses', 'statuses.id', '=', 'santris.status_id')
            ->groupBy('statuses.nama')
            ->orderByDesc('total')
            ->get();

        $labels = $grouped->pluck('nama')->all();
        $data = $grouped->pluck('total')->all();

        $colors = [
            '#f59e0b',
            '#10b981',
            '#3b82f6',
            '#ef4444',
            '#8b5cf6',
            '#14b8a6',
            '#f97316',
            '#ec4899',
            '#84cc16',
            '#06b6d4',
        ];

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah Santri',
                    'data' => $data,
                    'backgroundColor' => array_slice($colors, 0, count($labels)),
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
        ];
    }
}
