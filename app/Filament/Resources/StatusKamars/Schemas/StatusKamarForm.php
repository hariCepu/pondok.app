<?php

namespace App\Filament\Resources\StatusKamars\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StatusKamarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Status')
                    ->required()
                    ->maxLength(255),

                ColorPicker::make('warna')
                    ->label('Warna'),
            ]);
    }
}
