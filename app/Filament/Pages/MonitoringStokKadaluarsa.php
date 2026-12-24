<?php

namespace App\Filament\Pages;

use App\Models\UkpObat;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class MonitoringStokKadaluarsa extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $title = 'Monitoring Stok & Kadaluarsa';

    protected static string|\UnitEnum|null $navigationGroup = 'Bidang Kesehatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $navigationLabel = 'MONITOR STOK & KADALUARSA';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.monitoring-stok-kadaluarsa';

    public ?int $unit_ukp_id = null;

    public function mount(): void
    {
        $this->form->fill([
            'unit_ukp_id' => auth()->user()?->unit_ukp_id,
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([

                Select::make('unit_ukp_id')
                    ->label('Unit UKP')
                    ->options(fn () => \App\Models\UkpUnit::orderBy('nama')->pluck('nama', 'id'))
                    ->searchable()
                    ->live(),

            ]);
    }

    public function getData(): array
    {
        $unitId = $this->unit_ukp_id ?: auth()->user()?->unit_ukp_id;

        $query = UkpObat::query()->where('aktif', true);

        if ($unitId) {
            $query->where('unit_ukp_id', $unitId);
        }

        $stokMenipis = (clone $query)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        $kadaluarsa = (clone $query)
            ->whereNotNull('tanggal_kadaluarsa')
            ->whereBetween('tanggal_kadaluarsa', [today(), today()->addDays(90)])
            ->orderBy('tanggal_kadaluarsa')
            ->get();

        return [
            'stok_menipis' => $stokMenipis,
            'kadaluarsa' => $kadaluarsa,
            'total' => count($stokMenipis) + count($kadaluarsa),
        ];
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
