<?php

namespace App\Filament\Resources\UkpUnits\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpUnitInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('UNIT UKP')
                ->schema([

                    TextEntry::make('kode')
                        ->label('Kode'),

                    TextEntry::make('nama')
                        ->label('Nama'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan'),

                    TextEntry::make('aktif')
                        ->label('Aktif')
                        ->badge()
                        ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Tidak Aktif')
                        ->color(fn ($state) => $state ? 'success' : 'gray'),

                ])->columns(2),

        ]);
    }
}