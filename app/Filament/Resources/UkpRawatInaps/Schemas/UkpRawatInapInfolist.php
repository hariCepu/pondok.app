<?php

namespace App\Filament\Resources\UkpRawatInaps\Schemas;

use App\Models\UkpRawatInap;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class UkpRawatInapInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([

                Section::make('RAWAT INAP')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('pasienKesehatan.nama_lengkap')->label('Pasien'),
                        TextEntry::make('unit.nama')->label('Unit UKP'),
                        TextEntry::make('bed.nama_bed')->label('Bed')->placeholder('-'),
                        TextEntry::make('petugas.nama')->label('Petugas')->placeholder('-'),
                        TextEntry::make('tanggal_masuk')->label('Masuk')->date('d M Y'),
                        TextEntry::make('tanggal_keluar')->label('Keluar')->date('d M Y')->placeholder('-'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->state(fn ($record) => UkpRawatInap::statusLabels()[$record->status] ?? $record->status)
                            ->badge(),
                        TextEntry::make('diagnosis')->label('Diagnosis')->placeholder('-'),
                        TextEntry::make('catatan')->label('Catatan')->columnSpanFull(),

                    ]),

            ]);
    }
}
