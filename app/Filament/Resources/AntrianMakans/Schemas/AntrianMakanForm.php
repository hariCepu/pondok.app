<?php

namespace App\Filament\Resources\AntrianMakans\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class AntrianMakanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('SCAN OTOMATIS — LANGSUNG TERSIMPAN')
                ->schema([

                    View::make('scanner-makan-create'),

                    Grid::make(1)->schema([

                        TextInput::make('qr_value')
                            ->label('Scan QR / RFID')
                            ->placeholder('Scan QR atau tap RFID — langsung tersimpan...')
                            ->suffixActions([
                                Action::make('scan')
                                    ->icon('heroicon-o-magnifying-glass')
                                    ->label('Scan')
                                    ->action(fn ($livewire, $state) => $livewire->scanAndSave($state)),
                            ]),

                    ]),

                ]),

        ]);
    }
}
