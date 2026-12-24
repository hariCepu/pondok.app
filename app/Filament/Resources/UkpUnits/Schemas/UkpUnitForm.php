<?php

namespace App\Filament\Resources\UkpUnits\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpUnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('UNIT UKP')
                ->icon('heroicon-o-building-office-2')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('kode')
                            ->label('Kode')
                            ->maxLength(255)
                            ->required(),

                        TextInput::make('nama')
                            ->label('Nama')
                            ->maxLength(255)
                            ->required(),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                    ]),

                ]),

        ]);
    }
}