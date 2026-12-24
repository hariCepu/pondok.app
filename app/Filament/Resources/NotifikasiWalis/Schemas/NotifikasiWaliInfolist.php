<?php

namespace App\Filament\Resources\NotifikasiWalis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NotifikasiWaliInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('NOTIFIKASI')
                ->schema([

                    TextEntry::make('user.name')
                        ->label('Wali Penerima'),

                    TextEntry::make('santri.nama')
                        ->label('Santri'),

                    TextEntry::make('tipe')
                        ->label('Jenis')
                        ->badge(),

                    TextEntry::make('judul')
                        ->label('Judul'),

                    TextEntry::make('pesan')
                        ->label('Pesan'),

                    TextEntry::make('dibaca')
                        ->label('Dibaca')
                        ->badge()
                        ->formatStateUsing(fn ($state) => $state ? 'Ya' : 'Belum')
                        ->color(fn ($state) => $state ? 'success' : 'gray'),

                    TextEntry::make('created_at')
                        ->label('Dibuat')
                        ->dateTime('d M Y H:i'),

                ])->columns(2),

        ]);
    }
}
