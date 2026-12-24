<?php

namespace App\Filament\Resources\Kegiatans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA KEGIATAN')
                ->icon('heroicon-o-calendar-days')
                ->collapsible()
                ->schema([

                    Grid::make(2)->schema([

                        TextInput::make('nama')
                            ->label('Nama Kegiatan')
                            ->required()
                            ->columnSpan(2)
                            ->maxLength(255),

                        Select::make('kategori_kegiatan_id')
                            ->label('Kategori Kegiatan')
                            ->relationship('kategoriKegiatan', 'nama')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('nama')
                                    ->label('Nama Kategori')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->createOptionAction(fn ($action) => $action
                                ->label('+ Tambah Kategori Baru')),

                        Select::make('jenis')
                            ->label('Jenis Kegiatan')
                            ->options([
                                'ibadah' => 'Ibadah',
                                'belajar' => 'Belajar / Sekolah',
                                'kegiatan' => 'Kegiatan Pondok',
                                'olahraga' => 'Olahraga',
                                'lainnya' => 'Lainnya',
                            ]),

                        TextInput::make('lokasi')
                            ->label('Lokasi')
                            ->maxLength(255),

                        Toggle::make('wajib')
                            ->label('Wajib')
                            ->default(true),

                        Toggle::make('aktif')
                            ->label('Aktif')
                            ->default(true),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),

                    ]),

                ]),

        ]);
    }
}
