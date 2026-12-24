p<?php

namespace App\Filament\Resources\ChecklistKebersihans\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ChecklistKebersihanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kelompok.nama')
                    ->label('Kelompok'),
                TextEntry::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y'),

                TextEntry::make('periode')
                    ->label('Periode')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'harian' => 'success',
                        'mingguan' => 'warning',
                        'bulanan' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'harian' => 'Harian',
                        'mingguan' => 'Mingguan',
                        'bulanan' => 'Bulanan',
                        default => ucfirst($state),
                    }),

                TextEntry::make('koordinator')
                    ->label('Koordinator / PJ'),

                ImageEntry::make('foto')
                    ->label('Foto Bukti')
                    ->disk('public')
                    ->extraImgAttributes(['class' => 'rounded-lg object-cover'])
                    ->height(240),

                TextEntry::make('catatan')
                    ->label('Catatan'),

                RepeatableEntry::make('items')
                    ->label('Hasil Pengecekan')
                    ->schema([
                        TextEntry::make('item.nama_item')
                            ->label('Item'),

                        TextEntry::make('is_checked')
                            ->label('Status')
                            ->formatStateUsing(fn ($state) => $state ? '✅ Bersih' : '❌ Belum'),
                    ]),
            ]);
    }
}
