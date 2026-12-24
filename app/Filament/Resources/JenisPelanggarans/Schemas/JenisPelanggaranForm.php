<?php

namespace App\Filament\Resources\JenisPelanggarans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JenisPelanggaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA JENIS PELANGGARAN')
                ->icon('heroicon-o-exclamation-triangle')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama')
                            ->label('Nama Pelanggaran')
                            ->required()
                            ->columnSpan(2)
                            ->maxLength(255),

                        TextInput::make('kategori')
                            ->label('Kategori')
                            ->maxLength(255),

                        Select::make('tingkat')
                            ->label('Tingkat')
                            ->options([
                                'ringan' => 'Ringan',
                                'sedang' => 'Sedang',
                                'berat' => 'Berat',
                            ])
                            ->default('ringan'),

                        TextInput::make('poin')
                            ->label('Poin')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                    ]),

                ]),

        ]);
    }
}
