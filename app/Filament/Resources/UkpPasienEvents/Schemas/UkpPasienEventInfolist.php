<?php

namespace App\Filament\Resources\UkpPasienEvents\Schemas;

use App\Models\UkpPasienEvent;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpPasienEventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('PASIEN EVENT')
                ->schema([

                    TextEntry::make('eventKesehatan.nama_event')
                        ->label('Event Kesehatan'),

                    TextEntry::make('nama_peserta')
                        ->label('Nama Peserta'),

                    TextEntry::make('jenis_kelamin')
                        ->label('Jenis Kelamin'),

                    TextEntry::make('waktu_kejadian')
                        ->label('Waktu Kejadian')
                        ->dateTime('d M Y H:i'),

                    TextEntry::make('lokasi')
                        ->label('Lokasi'),

                    TextEntry::make('petugas.nama')
                        ->label('Petugas'),

                    TextEntry::make('status_akhir')
                        ->label('Status Akhir')
                        ->badge()
                        ->formatStateUsing(fn ($state) => UkpPasienEvent::statusAkhirLabels()[$state] ?? $state)
                        ->color(fn (string $state): string => match ($state) {
                            'selesai_lokasi' => 'success',
                            'dibawa_ukp' => 'warning',
                            'dirujuk_rs' => 'danger',
                            default => 'gray',
                        }),

                    TextEntry::make('keluhan')
                        ->label('Keluhan'),

                    TextEntry::make('pemeriksaan')
                        ->label('Pemeriksaan'),

                    TextEntry::make('tindakan')
                        ->label('Tindakan'),

                    TextEntry::make('obat')
                        ->label('Obat'),

                    TextEntry::make('catatan')
                        ->label('Catatan'),

                ])->columns(2),

        ]);
    }
}