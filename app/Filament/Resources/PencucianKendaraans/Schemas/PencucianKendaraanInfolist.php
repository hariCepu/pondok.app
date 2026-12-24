<?php

namespace App\Filament\Resources\PencucianKendaraans\Schemas;

use App\Models\PencucianKendaraan;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class PencucianKendaraanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('PENCUCIAN KENDARAAN')
                ->columns(2)
                ->schema([

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y')
                        ->badge(),

                    TextEntry::make('kendaraan')
                        ->label('Kendaraan')
                        ->state(fn ($record) => $record->kendaraan
                            ? $record->kendaraan->no_plat.' — '.$record->kendaraan->merk
                            : '-'),

                    TextEntry::make('jenis_cuci')
                        ->label('Jenis Cuci')
                        ->formatStateUsing(fn (?string $state) => $state ? (PencucianKendaraan::jenisCuciLabels()[$state] ?? $state) : '-')
                        ->badge()
                        ->color('info'),

                    TextEntry::make('kategori_tempat')
                        ->label('Kategori Tempat')
                        ->formatStateUsing(fn (?string $state) => $state ? (PencucianKendaraan::kategoriTempatLabels()[$state] ?? $state) : '-')
                        ->badge()
                        ->color(fn (?string $state) => $state === PencucianKendaraan::TEMPAT_INTERNAL ? 'success' : 'warning'),

                    TextEntry::make('nama_tempat_cuci')
                        ->label('Nama Tempat / Lokasi')
                        ->placeholder('-'),

                    TextEntry::make('biaya')
                        ->label('Biaya')
                        ->money('IDR')
                        ->badge()
                        ->color('danger'),

                    TextEntry::make('petugas')
                        ->label('Petugas / Penanggung Jawab')
                        ->state(fn ($record) => $record->petugas?->nama ?? '-')
                        ->placeholder('-'),

                    TextEntry::make('keterangan')
                        ->label('Keterangan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    TextEntry::make('bukti_kwitansi')
                        ->label('Bukti Kwitansi')
                        ->state(fn ($record) => $record->bukti_kwitansi ? 'Buka Bukti' : '-')
                        ->color('primary')
                        ->icon(fn ($record) => $record->bukti_kwitansi ? 'heroicon-o-paper-clip' : null)
                        ->url(fn ($record) => $record->bukti_kwitansi
                            ? Storage::disk('public')->url($record->bukti_kwitansi)
                            : null)
                        ->openUrlInNewTab()
                        ->columnSpanFull(),

                    ImageEntry::make('foto_kegiatan')
                        ->label('Foto Kegiatan')
                        ->disk('public')
                        ->extraImgAttributes(['class' => 'rounded-lg object-cover'])
                        ->height(240)
                        ->columnSpanFull(),

                ]),

        ]);
    }
}