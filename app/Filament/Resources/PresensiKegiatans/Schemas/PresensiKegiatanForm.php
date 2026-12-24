<?php

namespace App\Filament\Resources\PresensiKegiatans\Schemas;

use App\Models\JadwalKegiatan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PresensiKegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('PRESENSI KEGIATAN')
                ->icon('heroicon-o-clipboard-document-check')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        Select::make('jadwal_kegiatan_id')
                            ->label('Jadwal Kegiatan')
                            ->relationship('jadwalKegiatan', 'id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->columnSpan(2)
                            ->afterStateUpdated(fn ($state, Set $set) => $set('kegiatan_id', $state
                                    ? optional(JadwalKegiatan::find($state))->kegiatan_id
                                    : null)
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->kegiatan->nama ?? 'Kegiatan').
                                    ' — '.ucfirst($record->hari).
                                    ' '.optional($record->jam_mulai)->format('H:i')
                            ),

                        Hidden::make('kegiatan_id'),

                        Select::make('santri_id')
                            ->label('Santri')
                            ->relationship('santri', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(
                                fn ($record) => ($record->nama ?? '').
                                    ' ('.($record->nis ?? '-').')'
                            ),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'hadir' => 'Hadir',
                                'terlambat' => 'Terlambat',
                                'izin' => 'Izin',
                                'sakit' => 'Sakit',
                                'tidak_hadir' => 'Tidak Hadir',
                            ])
                            ->default('hadir')
                            ->required(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        TimePicker::make('jam_presensi')
                            ->label('Jam Presensi')
                            ->seconds(false)
                            ->default(now()->format('H:i')),

                        Select::make('metode')
                            ->label('Metode Presensi')
                            ->options([
                                'manual' => 'Manual',
                                'rfid' => 'RFID',
                                'qrcode' => 'QR Code',
                            ])
                            ->default('manual')
                            ->required(),

                    ]),

                ]),

            Section::make('CATATAN')
                ->icon('heroicon-o-pencil-square')
                ->collapsible()
                ->schema([

                    Textarea::make('catatan')
                        ->label('Catatan')
                        ->rows(2),

                ]),

        ]);
    }
}
