<?php

namespace App\Filament\Resources\TipeKamars\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TipeKamarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Tipe Kamar')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
