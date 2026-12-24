<?php

namespace App\Filament\Resources\Izins\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class IzinInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA IZIN')
                ->schema([

                    TextEntry::make('santri.nama')
                        ->label('Santri'),

                    TextEntry::make('jenis')
                        ->label('Jenis'),

                    TextEntry::make('tanggal_mulai')
                        ->label('Tanggal Mulai')
                        ->date('d M Y'),

                    TextEntry::make('tanggal_selesai')
                        ->label('Tanggal Selesai')
                        ->date('d M Y'),

                    TextEntry::make('alasan')
                        ->label('Alasan'),

                ])->columns(2),

            Section::make('PERSETUJUAN PONDOK')
                ->schema([

                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'disetujui' => 'success',
                            'ditolak' => 'danger',
                            'selesai' => 'info',
                            default => 'warning',
                        }),

                    TextEntry::make('catatan_pondok')
                        ->label('Catatan Pondok'),

                    TextEntry::make('penyetuju.name')
                        ->label('Disetujui oleh'),

                    TextEntry::make('disetujui_at')
                        ->label('Waktu')
                        ->dateTime('d M Y H:i'),

                ])->columns(2),

        ]);
    }
}
