<?php

namespace App\Filament\Resources\PertamananHasils\Schemas;

use App\Models\PertamananHasil;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PertamananHasilInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('HASIL GREEN HOUSE')
                ->columns(2)
                ->schema([

                    TextEntry::make('tanggal')
                        ->label('Tanggal')
                        ->date('d M Y')
                        ->badge(),

                    TextEntry::make('kategori')
                        ->label('Kategori')
                        ->formatStateUsing(fn (?string $state) => $state ? (PertamananHasil::kategoriLabels()[$state] ?? $state) : '-')
                        ->badge()
                        ->color('info'),

                    TextEntry::make('lokasi')
                        ->label('Lokasi')
                        ->state(fn ($record) => $record->lokasi?->nama ?? '-'),

                    TextEntry::make('nama_hasil')
                        ->label('Nama Hasil'),

                    TextEntry::make('jumlah')
                        ->label('Jumlah')
                        ->suffix(fn ($record) => $record->satuan ? ' '.$record->satuan : '')
                        ->placeholder('-'),

                    TextEntry::make('harga_jual')
                        ->label('Harga Jual')
                        ->money('IDR'),

                    TextEntry::make('total')
                        ->label('Total')
                        ->money('IDR')
                        ->color('success')
                        ->badge(),

                    TextEntry::make('keterangan')
                        ->label('Keterangan')
                        ->columnSpanFull()
                        ->placeholder('-'),

                    ImageEntry::make('dokumentasi')
                        ->label('Foto / Dokumentasi')
                        ->disk('public')
                        ->extraImgAttributes(['class' => 'rounded-lg object-cover'])
                        ->height(240)
                        ->columnSpanFull(),

                ]),

        ]);
    }
}
