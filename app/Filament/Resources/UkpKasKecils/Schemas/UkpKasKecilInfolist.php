<?php

namespace App\Filament\Resources\UkpKasKecils\Schemas;

use App\Models\UkpKasKecil;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class UkpKasKecilInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KAS KECIL')
                ->schema([

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y'),

                    TextEntry::make('jenis_label')
                        ->label('Jenis Transaksi')
                        ->state(fn ($record) => UkpKasKecil::jenisLabels()[$record->jenis] ?? $record->jenis)
                        ->badge()
                        ->color(fn ($record) => $record->jenis === UkpKasKecil::JENIS_DEBIT ? 'success' : 'danger'),

                    TextEntry::make('nominal')
                        ->label('Nominal (Rp)')
                        ->money('IDR')
                        ->color(fn ($record) => $record->jenis === UkpKasKecil::JENIS_DEBIT ? 'success' : 'danger'),

                    TextEntry::make('keterangan')
                        ->label('Nama / Uraian')
                        ->columnSpanFull(),

                    TextEntry::make('unit.nama')
                        ->label('Unit UKP')
                        ->placeholder('-'),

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