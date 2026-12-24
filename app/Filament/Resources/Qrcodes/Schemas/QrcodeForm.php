<?php

namespace App\Filament\Resources\Qrcodes\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class QrcodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('GENERATE / INPUT QR CODE')
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        TextInput::make('code')
                            ->label('Kode QR')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->hintIcon('heroicon-o-sparkles', 'Klik "Generate" untuk buat otomatis')
                            ->suffixActions([

                                Action::make('generate')
                                    ->icon('heroicon-o-arrow-path')
                                    ->label('Generate')
                                    ->action(function (Set $set, $state) {
                                        $generated = 'T'.strtoupper(substr(uniqid(), -6).substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4));
                                        $set('code', $generated);
                                    }),
                            ]),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'nonaktif' => 'Nonaktif',
                            ])
                            ->default('aktif')
                            ->required(),

                        Select::make('tamu_id')
                            ->label('Tautkan ke Tamu')
                            ->relationship('tamu', 'nama_tamu')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        DateTimePicker::make('generated_at')
                            ->label('Tanggal Generate')
                            ->default(now()),

                    ]),
                ]),
        ]);
    }
}
