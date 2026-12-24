<?php

namespace App\Filament\Resources\UkpRujukans\Schemas;

use App\Models\UkpRujukan;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpRujukanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('RUJUKAN RUMAH SAKIT')
                ->schema([

                    TextEntry::make('pasienKesehatan.nama_lengkap')
                        ->label('Pasien Kesehatan'),

                    TextEntry::make('unit.nama')
                        ->label('Unit UKP'),

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y'),

                    TextEntry::make('jam')
                        ->label('Jam'),

                    TextEntry::make('nama_rumah_sakit')
                        ->label('Nama Rumah Sakit'),

                    TextEntry::make('kendaraan')
                        ->label('Kendaraan'),

                    TextEntry::make('petugas.nama')
                        ->label('Petugas'),

                    TextEntry::make('pendamping.nama')
                        ->label('Pendamping'),

                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->formatStateUsing(fn ($state) => UkpRujukan::statusLabels()[$state] ?? $state)
                        ->color(fn (string $state): string => match ($state) {
                            'selesai' => 'success',
                            'dirujuk' => 'info',
                            'ditangani_rs' => 'warning',
                            'kembali' => 'primary',
                            default => 'gray',
                        }),

                    TextEntry::make('alasan')
                        ->label('Alasan'),

                    TextEntry::make('diagnosis')
                        ->label('Diagnosis'),

                    TextEntry::make('catatan')
                        ->label('Catatan'),

                ])->columns(2),

        ]);
    }
}