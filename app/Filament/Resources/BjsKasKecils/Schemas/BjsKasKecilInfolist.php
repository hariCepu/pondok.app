<?php

namespace App\Filament\Resources\BjsKasKecils\Schemas;

use App\Models\BjsKasKecil;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class BjsKasKecilInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('KAS KECIL BENGKEL & SOPIR')
                ->schema([

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y'),

                    TextEntry::make('jenis_label')
                        ->label('Jenis Transaksi')
                        ->state(fn ($record) => BjsKasKecil::jenisLabels()[$record->jenis] ?? $record->jenis)
                        ->badge()
                        ->color(fn ($record) => $record->jenis === BjsKasKecil::JENIS_DEBIT ? 'success' : 'danger'),

                    TextEntry::make('nominal')
                        ->label('Nominal (Rp)')
                        ->money('IDR')
                        ->color(fn ($record) => $record->jenis === BjsKasKecil::JENIS_DEBIT ? 'success' : 'danger'),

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