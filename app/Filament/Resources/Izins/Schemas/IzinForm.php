<?php

namespace App\Filament\Resources\Izins\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IzinForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA IZIN')
                ->icon('heroicon-o-clipboard-document-list')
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

                        Select::make('user_id')
                            ->label('Diajukan oleh (Wali)')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        TextInput::make('jenis')
                            ->label('Jenis')
                            ->maxLength(255)
                            ->nullable(),

                        DatePicker::make('tanggal_mulai')
                            ->label('Tanggal Mulai')
                            ->required(),

                        DatePicker::make('tanggal_selesai')
                            ->label('Tanggal Selesai')
                            ->afterOrEqual('tanggal_mulai')
                            ->nullable(),

                        Textarea::make('alasan')
                            ->label('Alasan')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                    ]),

                ]),

            Section::make('PERSETUJUAN PONDOK')
                ->icon('heroicon-o-check-badge')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'menunggu' => 'Menunggu',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'selesai' => 'Selesai',
                            ])
                            ->default('menunggu')
                            ->required(),

                        Textarea::make('catatan_pondok')
                            ->label('Catatan Pondok')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),

                    ]),

                ]),

        ]);
    }
}
