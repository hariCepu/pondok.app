<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('role')
                    ->options([
                        'admin' => 'Admin',
                        'petugas' => 'Petugas',
                        'santri' => 'Santri',
                        'wali' => 'Wali',
                        'admin_kesehatan' => 'Admin Kesehatan',
                        'kepala_bidang_kesehatan' => 'Kepala Bidang Kesehatan',
                        'petugas_ukp' => 'Petugas UKP',
                        'petugas_farmasi' => 'Petugas Farmasi',
                        'petugas_ukp_event' => 'Petugas Kesehatan Event',
                    ])
                    ->required(),

                Select::make('santris')
                    ->label('Anak / Santri (untuk Wali)')
                    ->relationship('santris', 'nama')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->visible(fn ($get) => $get('role') === 'wali'),

                Select::make('unit_ukp_id')
                    ->label('Unit UKP (untuk Petugas UKP)')
                    ->relationship('unitUkp', 'nama')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->visible(fn ($get) => in_array($get('role'), ['petugas_ukp', 'petugas_farmasi', 'petugas_ukp_event'], true))
                    ->helperText('Pilih unit yang ditangani petugas. Kosongkan bila menangani semua unit.'),

                CheckboxList::make('menu_permissions')
                    ->label('Hak Akses Menu (Panel Admin)')
                    ->options(fn () => static::menuPermissionOptions())
                    ->columns(2)
                    ->visible(fn ($get) => $get('role') !== 'admin' && $get('role') !== 'wali')
                    ->helperText('Centang menu yang boleh diakses user ini di /admin. Admin otomatis mendapat semua menu; Wali memakai portal /portal (bukan /admin).'),

                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $context) => $context === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->dehydrateStateUsing(fn ($state) => bcrypt($state)),
            ]);
    }

    /**
     * Daftar opsi menu yang boleh diizinkan ke role non-admin.
     * Menghilangkan menu khusus admin (admin_only).
     */
    public static function menuPermissionOptions(): array
    {
        return collect(array_merge(config('roles.resources'), config('roles.pages')))
            ->except(config('roles.admin_only', []))
            ->map(fn (array $meta) => $meta['label'])
            ->toArray();
    }
}
