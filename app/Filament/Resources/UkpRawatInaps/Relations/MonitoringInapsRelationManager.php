<?php

namespace App\Filament\Resources\UkpRawatInaps\Relations;

use App\Filament\Resources\UkpRawatInaps\UkpRawatInapResource;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MonitoringInapsRelationManager extends RelationManager
{
    protected static string $relationship = 'monitorings';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([

            Select::make('petugas_id')
                ->label('Petugas')
                ->relationship('petugas', 'nama', fn ($query) => $query->petugasKesehatan()->where('aktif', true))
                ->searchable()
                ->preload()
                ->nullable(),

            DatePicker::make('tanggal')
                ->default(now())
                ->required(),

            TimePicker::make('jam')
                ->seconds(false),

            TextInput::make('suhu')
                ->label('Suhu (°C)')
                ->numeric()
                ->step('0.1'),

            TextInput::make('tekanan_darah')
                ->label('Tekanan Darah'),

            TextInput::make('denyut_nadi')
                ->label('Denyut Nadi')
                ->numeric(),

            TextInput::make('saturasi_oksigen')
                ->label('Saturasi O2 (%)')
                ->numeric(),

            Textarea::make('kondisi')
                ->label('Kondisi')
                ->rows(2),

            Textarea::make('tindakan')
                ->label('Tindakan')
                ->rows(2),

            Textarea::make('obat')
                ->label('Obat')
                ->rows(2),

            Textarea::make('catatan')
                ->label('Catatan')
                ->rows(2),

        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y'),

                TextColumn::make('jam')
                    ->label('Jam'),

                TextColumn::make('petugas.nama')
                    ->label('Petugas'),

                TextColumn::make('suhu')
                    ->label('Suhu'),

                TextColumn::make('tekanan_darah')
                    ->label('TD'),

                TextColumn::make('kondisi')
                    ->label('Kondisi')
                    ->limit(30),

            ])
            ->filters([])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(fn (array $data) => array_merge($data, ['created_by' => auth()->id()])),
            ]);
    }
}
