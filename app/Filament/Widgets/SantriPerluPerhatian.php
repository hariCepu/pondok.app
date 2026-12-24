<?php

namespace App\Filament\Widgets;

use App\Models\Pengaturan;
use App\Models\Santri;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class SantriPerluPerhatian extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Santri Perlu Perhatian';

    // Konfigurasi: jumlah kemunculan dalam N hari terakhir untuk dianggap perlu perhatian
    // Default (fallback) bila belum diatur di tabel `pengaturans`:
    //   monitoring_ambang_absensi, monitoring_ambang_pelanggaran, monitoring_hari_terakhir
    protected static int $absensiAmbang = 3;

    protected static int $pelanggaranAmbang = 2;

    protected static int $hariTerakhir = 7;

    public static function ambangAbsensi(): int
    {
        return (int) (Pengaturan::getValue('monitoring_ambang_absensi', static::$absensiAmbang));
    }

    public static function ambangPelanggaran(): int
    {
        return (int) (Pengaturan::getValue('monitoring_ambang_pelanggaran', static::$pelanggaranAmbang));
    }

    public static function jumlahHariTerakhir(): int
    {
        return (int) (Pengaturan::getValue('monitoring_hari_terakhir', static::$hariTerakhir));
    }

    public function table(Table $table): Table
    {
        $sejak = now()->subDays(static::jumlahHariTerakhir())->startOfDay();

        return $table
            ->query(
                Santri::query()
                    ->where('aktif', true)
                    ->withCount([
                        'presensiKegiatans as total_tidak_hadir' => function ($q) use ($sejak) {
                            $q->whereIn('status', ['tidak_hadir', 'terlambat'])
                                ->where('tanggal', '>=', $sejak->toDateString());
                        },
                        'pelanggarans as total_pelanggaran' => function ($q) use ($sejak) {
                            $q->where('tanggal', '>=', $sejak->toDateString());
                        },
                    ])
                    ->having('total_tidak_hadir', '>=', static::ambangAbsensi())
                    ->orHaving('total_pelanggaran', '>=', static::ambangPelanggaran())
                    ->orderByDesc('total_pelanggaran')
            )
            ->columns([

                TextColumn::make('nama')
                    ->label('SANTRI')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nis')
                    ->label('NIS')
                    ->searchable(),

                TextColumn::make('kamarSantri.nama_kamar')
                    ->label('KAMAR')
                    ->badge(),

                TextColumn::make('total_tidak_hadir')
                    ->label('ABSENSI')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                TextColumn::make('total_pelanggaran')
                    ->label('PELANGGARAN')
                    ->badge()
                    ->color('danger')
                    ->sortable(),

            ])
            ->filters([
                SelectFilter::make('kamar_santri_id')
                    ->label('Kamar')
                    ->relationship('kamarSantri', 'nama_kamar')
                    ->searchable()
                    ->preload(),
            ])
            ->defaultPaginationPageOption(10);
    }
}
