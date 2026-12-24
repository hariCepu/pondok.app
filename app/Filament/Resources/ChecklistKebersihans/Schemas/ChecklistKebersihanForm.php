<?php

namespace App\Filament\Resources\ChecklistKebersihans\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ChecklistKebersihanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('kelompok_kebersihan_id')
                    ->label('Kelompok Kebersihan')
                    ->relationship('kelompok', 'nama')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live(),

                Grid::make(2)->schema([
                    DatePicker::make('tanggal')
                        ->label('Tanggal')
                        ->required()
                        ->default(now()),

                    Select::make('periode')
                        ->label('Periode')
                        ->required()
                        ->default('harian')
                        ->options([
                            'harian' => 'Harian',
                            'mingguan' => 'Mingguan',
                            'bulanan' => 'Bulanan',
                        ]),
                ]),

                TextInput::make('koordinator')
                    ->label('Koordinator / PJ')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('foto')
                    ->label('Foto Bukti')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('kebersihan/foto')
                    ->columnSpanFull(),

                Textarea::make('catatan')
                    ->label('Catatan')
                    ->rows(2),

                Repeater::make('items')
                    ->label('Daftar Pengecekan')
                    ->relationship()
                    ->schema([
                        Select::make('item_kebersihan_id')
                            ->label('Item')
                            ->relationship('item', 'nama_item')
                            ->required()
                            ->disabled()
                            ->dehydrated(),

                        Checkbox::make('is_checked')
                            ->label('Bersih')
                            ->inline(),

                        TextInput::make('catatan')
                            ->label('Catatan')
                            ->maxLength(255),
                    ])
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columns(3),
            ]);
    }
}
