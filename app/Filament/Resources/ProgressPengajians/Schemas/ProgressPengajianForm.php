<?php

namespace App\Filament\Resources\ProgressPengajians\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProgressPengajianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA PROGRESS PENGAJIAN')
                ->icon('heroicon-o-chart-bar')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('santri_id')
                            ->label('Santri')
                            ->relationship('santri', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->nama ?? '').' ('.($record->nis ?? '-').')'
                            ),

                        Select::make('bidang_pengajian_id')
                            ->label('Bidang Pengajian')
                            ->relationship('bidangPengajian', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('posisi')
                            ->label('Posisi / Capaian')
                            ->placeholder('cth: Juz 15, Kitab Al-Jurumiyah Bab 3')
                            ->maxLength(255),

                        TextInput::make('persentase')
                            ->label('Progress (%)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->nullable(),

                        DatePicker::make('tanggal_update')
                            ->label('Tanggal Update')
                            ->required()
                            ->default(now()),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}
