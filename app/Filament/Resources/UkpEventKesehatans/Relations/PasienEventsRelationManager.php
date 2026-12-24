<?php

namespace App\Filament\Resources\UkpEventKesehatans\Relations;

use App\Models\UkpJenisPasien;
use App\Models\UkpPasienEvent;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PasienEventsRelationManager extends RelationManager
{
    protected static string $relationship = 'pasienEvents';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([

            Select::make('pasien_type')
                ->label('Jenis Pasien')
                ->options(UkpJenisPasien::options())
                ->live()
                ->required(),

            Select::make('santri_id')
                ->label('Santri')
                ->relationship('santri', 'nama')
                ->searchable()
                ->preload()
                ->nullable()
                ->visible(fn ($get) => $get('pasien_type') === UkpJenisPasien::KODE_SANTRI),

            Select::make('guru_id')
                ->label('Pengurus / Pegawai')
                ->relationship('guru', 'nama')
                ->searchable()
                ->preload()
                ->nullable()
                ->visible(fn ($get) => $get('pasien_type') === UkpJenisPasien::KODE_GURU),

            Select::make('tamu_id')
                ->label('Tamu')
                ->relationship('tamu', 'nama_tamu')
                ->searchable()
                ->preload()
                ->nullable()
                ->visible(fn ($get) => $get('pasien_type') === UkpJenisPasien::KODE_TAMU),

            TextInput::make('nama_peserta_luar')
                ->label('Nama Peserta Luar')
                ->visible(fn ($get) => in_array($get('pasien_type'), UkpJenisPasien::kodeSumberMaster(), true) === false),

            Select::make('jenis_kelamin')
                ->options(['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']),

            DateTimePicker::make('waktu_kejadian')
                ->label('Waktu Kejadian')
                ->default(now())
                ->required(),

            TextInput::make('lokasi')->label('Lokasi'),

            Textarea::make('keluhan')->label('Keluhan')->rows(2),
            Textarea::make('pemeriksaan')->label('Pemeriksaan')->rows(2),
            Textarea::make('tindakan')->label('Tindakan')->rows(2),
            Textarea::make('obat')->label('Obat')->rows(2),

            Select::make('petugas_id')
                ->label('Petugas')
                ->relationship('petugas', 'nama', fn ($query) => $query->petugasKesehatan()->where('aktif', true))
                ->searchable()
                ->preload()
                ->nullable(),

            Select::make('status_akhir')
                ->label('Status Akhir')
                ->options(UkpPasienEvent::statusAkhirLabels())
                ->default('selesai_lokasi'),

            Textarea::make('catatan')->label('Catatan')->rows(2),

        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nama_peserta')
                    ->label('Nama Peserta'),

                TextColumn::make('pasien_type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn ($state) => UkpPasienEvent::pasienTypeLabels()[$state] ?? $state),

                TextColumn::make('waktu_kejadian')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                TextColumn::make('keluhan')
                    ->label('Keluhan')
                    ->limit(25),

                TextColumn::make('status_akhir')
                    ->label('Status Akhir')
                    ->badge()
                    ->formatStateUsing(fn ($state) => UkpPasienEvent::statusAkhirLabels()[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'selesai_lokasi' => 'success',
                        'dibawa_ukp' => 'warning',
                        'dirujuk_rs' => 'danger',
                        default => 'gray',
                    }),

            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(fn (array $data) => array_merge($data, ['created_by' => auth()->id()])),
            ]);
    }
}
