<?php

namespace App\Filament\Resources\AturanKafarahs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AturanKafarahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('ATURAN KAFARAH / PEMBINAAN')
                ->icon('heroicon-o-scale')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('jenis_pelanggaran_id')
                            ->label('Jenis Pelanggaran')
                            ->relationship('jenisPelanggaran', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2),

                        Textarea::make('konsekuensi')
                            ->label('Konsekuensi / Aturan')
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('bentuk_pembinaan')
                            ->label('Bentuk Kafarah / Pembinaan')
                            ->maxLength(255),

                        TextInput::make('poin_batas')
                            ->label('Poin / Batas (jika digunakan)')
                            ->numeric()
                            ->minValue(0)
                            ->nullable(),

                        DatePicker::make('tanggal_mulai')
                            ->label('Tanggal Mulai Berlaku'),

                        Toggle::make('aktif')
                            ->label('Status Aktif')
                            ->default(true),

                    ]),

                ]),

        ]);
    }
}
