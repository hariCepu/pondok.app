<?php

namespace App\Filament\Resources\UkpStockMovements\Schemas;

use App\Models\UkpStockMovement;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpStockMovementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('HISTORI STOK')
                ->schema([

                    TextEntry::make('obat.nama')
                        ->label('Obat'),

                    TextEntry::make('unit.nama')
                        ->label('Unit UKP'),

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y'),

                    TextEntry::make('jenis')
                        ->label('Jenis')
                        ->badge()
                        ->formatStateUsing(fn ($state) => UkpStockMovement::jenisLabels()[$state] ?? $state)
                        ->color(fn (string $state): string => match ($state) {
                            'masuk' => 'success',
                            'keluar', 'rusak', 'kadaluarsa' => 'danger',
                            'pemberian_pasien' => 'warning',
                            'transfer_masuk', 'transfer_keluar' => 'info',
                            default => 'gray',
                        }),

                    TextEntry::make('jumlah_masuk')
                        ->label('Jumlah Masuk'),

                    TextEntry::make('jumlah_keluar')
                        ->label('Jumlah Keluar'),

                    TextEntry::make('stok_sebelum')
                        ->label('Stok Sebelum'),

                    TextEntry::make('stok_sesudah')
                        ->label('Stok Sesudah'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan'),

                ])->columns(2),

        ]);
    }
}