<?php

namespace App\Filament\Resources\UkpAuditLogs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UkpAuditLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('AUDIT KESEHATAN')
                ->schema([

                    TextEntry::make('module')
                        ->label('Modul'),

                    TextEntry::make('action')
                        ->label('Aksi'),

                    TextEntry::make('record_id')
                        ->label('ID Rekam'),

                    TextEntry::make('user.name')
                        ->label('User'),

                    TextEntry::make('created_at')
                        ->label('Waktu')
                        ->dateTime('d M Y H:i'),

                ])->columns(2),

        ]);
    }
}