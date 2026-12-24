<?php

namespace App\Filament\Resources\Tamus\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Table;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;

class TamusTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('qrcode')
                    ->label('QR')
                    ->html()
                    ->formatStateUsing(fn ($state) => $state
                        ? QrCodeFacade::format('svg')->size(50)->generate($state)
                        : ''),

                ImageColumn::make('foto')
                    ->label('FOTO')
                    ->disk('public')
                    ->square()
                    ->placeholder('Belum ada')
                    ->toggleable(),

                TextColumn::make('nama_tamu')
                    ->label('NAMA TAMU')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nomor_hp')
                    ->label('NO HP')
                    ->searchable(),

                TextColumn::make('asal')
                    ->label('ASAL')
                    ->searchable(),

                TextColumn::make('tanggal_kunjungan')
                    ->label('TGL KUNJUNGAN')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('jam_masuk')
                    ->label('JAM MASUK'),

                TextColumn::make('jam_keluar')
                    ->label('JAM KELUAR'),

                TextColumn::make('kategoriTamu.nama')
                    ->label('KATEGORI')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kamar.nama_kamar')
                    ->label('KAMAR')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('bertemu_dengan')
                    ->label('BERTEMU')
                    ->searchable(),

                IconColumn::make('status_menginap')
                    ->label('INAP')
                    ->boolean(),

                TextColumn::make('status_kunjungan')
                    ->label('STATUS')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu' => 'warning',
                        'Masuk' => 'info',
                        'Menginap' => 'primary',
                        'Keluar' => 'gray',
                        'Selesai' => 'success',
                    }),

                TextColumn::make('created_at')
                    ->label('TGL INPUT')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(),

            ])

            ->filters([])

            ->recordActions([
                ActionGroup::make([
                    Action::make('printIdCard')
                        ->label('Cetak ID Card')
                        ->icon('heroicon-o-printer')
                        ->color('gray')
                        ->url(fn ($record) => route('id-card', $record))
                        ->openUrlInNewTab(),
                    ViewAction::make(),
                    EditAction::make(),
                ]),
            ])

            ->recordActionsPosition(RecordActionsPosition::BeforeColumns)

            ->striped()

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
