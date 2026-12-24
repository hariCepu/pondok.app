<?php

namespace App\Filament\Resources\Pelanggarans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PelanggaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA PELANGGARAN')
                ->icon('heroicon-o-shield-exclamation')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('santri_id')
                            ->label('Santri')
                            ->relationship('santri', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2)
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->nama ?? '').' ('.($record->nis ?? '-').')'
                            ),

                        Select::make('jenis_pelanggaran_id')
                            ->label('Jenis Pelanggaran')
                            ->relationship('jenisPelanggaran', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2)
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->nama ?? '').
                                    ($record->poin ? " [{$record->poin} poin]" : '')
                            ),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                    ]),

                ]),

            Section::make('KETERANGAN')
                ->icon('heroicon-o-pencil-square')
                ->collapsible()
                ->schema([

                    Textarea::make('keterangan')
                        ->label('Keterangan')
                        ->rows(3)
                        ->columnSpanFull(),

                ]),

            Section::make('TAMPILAN PORTAL WALI')
                ->icon('heroicon-o-eye')
                ->collapsible()
                ->schema([

                    Toggle::make('tampil_ke_wali')
                        ->label('Ditampilkan kepada wali')
                        ->helperText('Jika YA, pelanggaran ini muncul di portal wali santri. Jika TIDAK, hanya internal pondok.'),

                ]),

        ]);
    }
}
