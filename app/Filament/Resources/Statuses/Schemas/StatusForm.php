<?php

namespace App\Filament\Resources\Statuses\Schemas;

use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class StatusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Data Status')

                    /**
                     * RESPONSIVE GRID
                     */
                    ->schema([

                        Grid::make([
                            'default' => 1,
                            'md' => 2,
                            'xl' => 4,
                        ])
                            ->schema([

                                TextInput::make('nama')
                                    ->label('Nama Status')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan([
                                        'default' => 1,
                                        'md' => 1,
                                        'xl' => 2,
                                    ]),

                            ]),

                    ]),

            ]);
    }
}
