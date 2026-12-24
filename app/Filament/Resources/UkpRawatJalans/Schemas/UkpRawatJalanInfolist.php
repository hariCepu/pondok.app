<?php

namespace App\Filament\Resources\UkpRawatJalans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpRawatJalanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('RAWAT JALAN')
                ->schema([

                    TextEntry::make('pasienKesehatan.nama_lengkap')
                        ->label('Pasien Kesehatan'),

                    TextEntry::make('unit.nama')
                        ->label('Unit UKP'),

                    TextEntry::make('jadwal_kontrol')
                        ->label('Jadwal Kontrol')
                        ->date('d M Y'),

                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->formatStateUsing(fn ($state) => $state === 'selesai' ? 'Selesai' : 'Proses')
                        ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'warning'),

                    TextEntry::make('tindakan')
                        ->label('Tindakan'),

                    TextEntry::make('catatan')
                        ->label('Catatan'),

                ])->columns(2),

        ]);
    }
}