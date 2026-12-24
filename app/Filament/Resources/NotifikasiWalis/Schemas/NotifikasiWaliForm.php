<?php

namespace App\Filament\Resources\NotifikasiWalis\Schemas;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class NotifikasiWaliForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('TARGET PENERIMA')
                ->icon('heroicon-o-user')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('user_id')
                            ->label('Wali Penerima')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('santri_id')
                            ->label('Santri (opsional)')
                            ->relationship('santri', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->nama ?? '').' ('.($record->nis ?? '-').')'
                            ),

                    ]),

                ]),

            Section::make('ISI NOTIFIKASI')
                ->icon('heroicon-o-bell-alert')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('tipe')
                            ->label('Jenis')
                            ->options([
                                'informasi' => 'Informasi',
                                'kehadiran' => 'Kehadiran',
                                'izin' => 'Izin',
                                'pelanggaran' => 'Pelanggaran',
                                'pembinaan' => 'Pembinaan',
                                'pengumuman' => 'Pengumuman',
                            ])
                            ->default('informasi')
                            ->required(),

                        TextInput::make('judul')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('pesan')
                            ->label('Pesan')
                            ->rows(3)
                            ->columnSpanFull(),

                    ]),

                ]),

        ]);
    }
}
