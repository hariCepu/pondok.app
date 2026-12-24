<?php

namespace App\Filament\Resources\PertamananKasKecils\Schemas;

use App\Models\PertamananKasKecil;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class PertamananKasKecilInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KAS KECIL PERTAMANAN & GREEN HOUSE')
                ->schema([

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y'),

                    TextEntry::make('jenis_label')
                        ->label('Jenis Transaksi')
                        ->state(fn ($record) => PertamananKasKecil::jenisLabels()[$record->jenis] ?? $record->jenis)
                        ->badge()
                        ->color(fn ($record) => $record->jenis === PertamananKasKecil::JENIS_DEBIT ? 'success' : 'danger'),

                    TextEntry::make('nominal')
                        ->label('Nominal (Rp)')
                        ->money('IDR')
                        ->color(fn ($record) => $record->jenis === PertamananKasKecil::JENIS_DEBIT ? 'success' : 'danger'),

                    TextEntry::make('keterangan')
                        ->label('Nama / Uraian')
                        ->columnSpanFull(),

                    TextEntry::make('saldo')
                        ->label('Saldo Berjalan')
                        ->money('IDR')
                        ->color('info'),

                    TextEntry::make('catatan')
                        ->label('Catatan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    TextEntry::make('bukti_kwitansi')
                        ->label('Bukti Kwitansi')
                        ->state(fn ($record) => $record->bukti_kwitansi ? 'Lihat Bukti' : null)
                        ->icon('heroicon-o-paper-clip')
                        ->color('primary')
                        ->url(fn ($record) => $record->bukti_kwitansi
                            ? Storage::disk('public')->url($record->bukti_kwitansi)
                            : null)
                        ->openUrlInNewTab()
                        ->placeholder('-'),

                    TextEntry::make('penanggungJawab.name')
                        ->label('Input Oleh')
                        ->placeholder('-'),

                ])->columns(2),

        ]);
    }
}
