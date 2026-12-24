<?php

namespace App\Filament\Widgets;

use App\Models\Santri;
use Filament\Widgets\ChartWidget;

class LaporanSantriPelajarChart extends ChartWidget
{
    protected static bool $isDiscovered = false;

    protected function getType(): string
    {
        return 'bar';
    }

    public function getHeading(): string
    {
        return 'Jumlah Santri per Pendidikan';
    }

    public function getDescription(): string
    {
        return 'Banyaknya santri pada setiap jenis pendidikan.';
    }

    protected function getData(): array
    {
        $grouped = Santri::query()
            ->selectRaw('pelajars.nama as nama, count(*) as total')
            ->join('pelajars', 'pelajars.id', '=', 'santris.pelajar_id')
            ->groupBy('pelajars.nama')
            ->orderByDesc('total')
            ->get();

        $labels = $grouped->pluck('nama')->all();
        $data = $grouped->pluck('total')->all();

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah Santri',
                    'data' => $data,
                    'backgroundColor' => '#f59e0b',
                    'hoverBackgroundColor' => '#d97706',
                    'borderRadius' => 6,
                ],
            ],
        ];
    }
}
