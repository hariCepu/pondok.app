<?php

namespace App\Filament\Resources\Qrcodes\Pages;

use App\Filament\Resources\Qrcodes\QrcodeResource;
use App\Models\Qrcode;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListQrcodes extends ListRecords
{
    protected static string $resource = QrcodeResource::class;

    protected static ?string $title = 'BIKIN QRCODE';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('generateBulk')
                ->label('Generate Massal')
                ->icon('heroicon-o-qr-code')
                ->form([
                    TextInput::make('prefix')
                        ->label('Prefix Kode')
                        ->default('T')
                        ->required()
                        ->maxLength(10),
                    TextInput::make('jumlah')
                        ->label('Jumlah')
                        ->numeric()
                        ->default(10)
                        ->required()
                        ->minValue(1)
                        ->maxValue(100),
                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'aktif' => 'Aktif',
                            'nonaktif' => 'Nonaktif',
                        ])
                        ->default('aktif'),
                ])
                ->action(function (array $data) {
                    $prefix = $data['prefix'];
                    $jumlah = (int) $data['jumlah'];
                    $status = $data['status'];

                    for ($i = 0; $i < $jumlah; $i++) {
                        Qrcode::create([
                            'code' => $prefix.strtoupper(substr(uniqid(), -6).substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4)),
                            'status' => $status,
                            'generated_at' => now(),
                        ]);
                    }

                    Notification::make()
                        ->title("$jumlah QR Code berhasil dibuat")
                        ->success()
                        ->send();
                }),
            Action::make('printAll')
                ->label('Cetak Semua')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->form([
                    TextInput::make('page')
                        ->label('Cetak sampai halaman')
                        ->numeric()
                        ->default(1)
                        ->required()
                        ->minValue(1)
                        ->helperText('Ukuran ID card 10.5x7.4 cm, 1 QR Code per lembar'),
                ])
                ->action(function (array $data) {
                    $page = (int) $data['page'];
                    $this->redirect(route('qrcode-print-all', ['page' => $page]));
                }),
        ];
    }
}
