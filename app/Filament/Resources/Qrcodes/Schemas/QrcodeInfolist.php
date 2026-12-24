<?php

namespace App\Filament\Resources\Qrcodes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QrcodeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('INFORMASI QR CODE')
                    ->schema([

                        Grid::make(['default' => 1, 'md' => 2])->schema([

                            TextEntry::make('code')
                                ->label('Kode QR')
                                ->copyable()
                                ->copyMessage('Tersalin')
                                ->copyMessageDuration(1500),

                            TextEntry::make('status')
                                ->label('Status')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'aktif' => 'success',
                                    'nonaktif' => 'danger',
                                }),

                            TextEntry::make('tamu.nama_tamu')
                                ->label('Tamu'),

                            TextEntry::make('generated_at')
                                ->label('Tanggal Generate')
                                ->dateTime('d M Y H:i'),

                            TextEntry::make('created_at')
                                ->label('Dibuat')
                                ->dateTime('d M Y H:i'),

                        ]),
                    ]),
            ]);
    }
}
