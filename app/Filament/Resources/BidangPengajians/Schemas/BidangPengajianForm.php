<?php

namespace App\Filament\Resources\BidangPengajians\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BidangPengajianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA BIDANG PENGAJIAN')
                ->icon('heroicon-o-academic-cap')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama')
                            ->label('Nama Bidang')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                    ]),

                ]),

        ]);
    }
}
