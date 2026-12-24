<?php

namespace App\Filament\Resources\Perbengkelans\Schemas;

use App\Models\Kendaraan;
use App\Models\Perbengkelan;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PerbengkelanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA PERBAIKAN')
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

                    TextEntry::make('jenisPerbaikan')
                        ->label('Jenis Perbaikan')
                        ->state(fn ($record) => $record->jenisPerbaikan?->nama ?? '-')
                        ->badge()
                        ->color('info'),

                    TextEntry::make('kategori_bengkel')
                        ->label('Kategori Bengkel')
                        ->formatStateUsing(fn (string $state) => Perbengkelan::kategoriLabels()[$state] ?? $state)
                        ->badge()
                        ->color(fn (string $state) => $state === Perbengkelan::KATEGORI_INTERNAL ? 'success' : 'warning'),

                    TextEntry::make('nama_bengkel')
                        ->label('Nama Bengkel')
                        ->placeholder('-'),

                    TextEntry::make('status')
                        ->label('Status')
                        ->formatStateUsing(fn (string $state) => Perbengkelan::statusLabels()[$state] ?? $state)
                        ->badge()
                        ->color(fn (string $state) => match ($state) {
                            Perbengkelan::STATUS_SELESAI => 'success',
                            Perbengkelan::STATUS_PROSES => 'warning',
                            default => 'gray',
                        }),

                    TextEntry::make('uraian')
                        ->label('Uraian Perbaikan')
                        ->columnSpanFull(),

                    TextEntry::make('biaya')
                        ->label('Biaya')
                        ->money('IDR')
                        ->color('danger')
                        ->badge(),

                    TextEntry::make('penanggungJawab')
                        ->label('Penanggung Jawab')
                        ->state(fn ($record) => $record->penanggungJawab?->nama ?? '-'),

                    TextEntry::make('catatan')
                        ->label('Catatan')
                        ->placeholder('-')
                        ->columnSpanFull(),

                    ImageEntry::make('bukti_foto')
                        ->label('Bukti Foto')
                        ->disk('public')
                        ->columnSpanFull()
                        ->placeholder('-'),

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