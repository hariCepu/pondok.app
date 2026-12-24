<?php

namespace App\Filament\Resources\UkpTransferObats\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpTransferObatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('TRANSFER OBAT')
                ->icon('heroicon-o-arrow-path')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('obat_id')
                            ->label('Obat')
                            ->relationship('obat', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('dari_unit_id')
                            ->label('Dari Unit')
                            ->relationship('dariUnit', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('ke_unit_id')
                            ->label('Ke Unit')
                            ->relationship('keUnit', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->numeric()
                            ->minValue(0.01)
                            ->required(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                    ]),

                ]),

        ]);
    }
}
