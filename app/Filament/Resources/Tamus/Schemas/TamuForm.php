<?php

namespace App\Filament\Resources\Tamus\Schemas;

use App\Models\Kamar;
use App\Models\Qrcode;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;

class TamuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            View::make('tamu-theme'),
            View::make('tamu-header'),

            Section::make('DATA UTAMA')
                ->icon('heroicon-o-user-circle')
                ->description('Informasi utama tamu perorangan.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        TextInput::make('nama_tamu')
                            ->label('Nama Tamu')
                            ->required(),

                        TextInput::make('nomor_hp')
                            ->label('Nomor HP')
                            ->tel()
                            ->maxLength(20),

                        TextInput::make('asal')
                            ->label('Asal (Kota/Instansi)'),

                        Select::make('kategori_tamu_id')
                            ->label('Kategori Tamu')
                            ->relationship('kategoriTamu', 'nama')
                            ->searchable()
                            ->preload()
                            ->live(),

                        Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan',
                            ]),

                        DatePicker::make('tanggal_kunjungan')
                            ->label('Tanggal Kunjungan')
                            ->default(now()),

                        TimePicker::make('jam_masuk')
                            ->label('Jam Masuk')
                            ->default(now()),

                        TimePicker::make('jam_keluar')
                            ->label('Jam Keluar'),

                        Textarea::make('keperluan')
                            ->label('Keperluan')
                            ->columnSpan(2)
                            ->rows(2),

                        TextInput::make('bertemu_dengan')
                            ->label('Bertemu Dengan'),

                    ]),
                ]),

            Section::make('IDENTITAS')
                ->icon('heroicon-o-identification')
                ->description('Data identitas tamu perorangan.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Select::make('jenis_identitas')
                            ->label('Jenis Identitas')
                            ->options([
                                'KTP' => 'KTP',
                                'SIM' => 'SIM',
                                'Paspor' => 'Paspor',
                                'Lainnya' => 'Lainnya',
                            ]),

                        TextInput::make('nomor_identitas')
                            ->label('Nomor Identitas'),

                    ]),
                ]),

            Section::make('QR CODE')
                ->icon('heroicon-o-qr-code')
                ->description('Pilih QR Code tamu yang tersedia atau scan melalui kamera.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Select::make('qrcode')
                            ->label('QR Code')
                            ->options(function ($record = null) {
                                $options = Qrcode::whereNull('tamu_id')->pluck('code', 'code');

                                if ($record?->qrcode) {
                                    $options->put($record->qrcode, $record->qrcode);
                                }

                                return $options;
                            })
                            ->searchable()
                            ->placeholder('Pilih QR Code yang tersedia...')
                            ->live()
                            ->hint(fn () => 'Tersedia: '.Qrcode::whereNull('tamu_id')->count())
                            ->suffixActions([
                                Action::make('refresh_qrcode_tamu')
                                    ->icon('heroicon-o-arrow-path')
                                    ->label('Refresh')
                                    ->action(fn (Set $set) => $set('qrcode', null)),
                            ]),

                        TextEntry::make('qrcode_preview')
                            ->label('Preview')
                            ->html()
                            ->state(function (Get $get) {
                                $code = $get('qrcode');
                                if (! $code) {
                                    $available = Qrcode::whereNull('tamu_id')->count();
                                    if ($available === 0) {
                                        return '<p class="text-warning-600 font-medium">Tidak ada QR Code tersedia. Generate QR Code massal terlebih dahulu.</p>';
                                    }

                                    return '<p class="text-gray-400">Pilih QR Code yang tersedia</p>';
                                }

                                return QrCodeFacade::format('svg')->size(200)->generate($code);
                            }),

                    ]),

                    View::make('scanner-form'),

                ]),

            Section::make('FOTO PENGUNJUNG')
                ->icon('heroicon-o-camera')
                ->description('Ambil foto pengunjung menggunakan webcam. Foto akan disimpan bersama data tamu.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([
                    View::make('tamu-webcam'),
                    Hidden::make('foto'),
                ]),

            Section::make('STATUS MENGINAP')
                ->icon('heroicon-o-home-modern')
                ->description('Aktifkan jika tamu menginap.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Toggle::make('status_menginap')
                            ->label('Menginap?')
                            ->default(false)
                            ->live(),

                    ]),
                ]),

            Section::make('INAP')
                ->icon('heroicon-o-building-office-2')
                ->description('Informasi kamar dan durasi menginap.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->visible(fn (Get $get): bool => $get('status_menginap'))
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Select::make('kamar_id')
                            ->label('Kamar Tamu')
                            ->options(fn (Get $get, $record = null) => Kamar::with('statusKamar')
                                ->when($get('kategori_tamu_id'), fn ($q, $id) => $q->where('kategori_tamu_id', $id))
                                ->get()
                                ->mapWithKeys(fn ($kamar) => [
                                    $kamar->id => $kamar->nama_kamar.' - '.($kamar->statusKamar?->nama ?? 'Kosong'),
                                ]))
                            ->searchable()
                            ->preload()
                            ->disableOptionWhen(fn (string $value, string $label, $record = null) => Kamar::find($value)?->statusKamar?->nama !== 'Kosong'
                                && (! $record || $record->kamar_id != $value)
                            )
                            ->hint(fn (Get $get) => 'Tersedia: '
                                .Kamar::whereHas('statusKamar', fn ($q) => $q->where('nama', 'Kosong'))
                                    ->when($get('kategori_tamu_id'), fn ($q, $id) => $q->where('kategori_tamu_id', $id))
                                    ->count()
                                .' kamar kosong')
                            ->placeholder(fn (Get $get) => Kamar::whereHas('statusKamar', fn ($q) => $q->where('nama', 'Kosong'))
                                ->when($get('kategori_tamu_id'), fn ($q, $id) => $q->where('kategori_tamu_id', $id))
                                ->count() === 0
                                ? 'Tidak ada kamar kosong'
                                : 'Pilih kamar...'),

                        DatePicker::make('tanggal_checkin')
                            ->label('Tanggal Check-in')
                            ->live()
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => self::hitungLamaInap($set, $get)),

                        DatePicker::make('tanggal_checkout')
                            ->label('Tanggal Check-out')
                            ->live()
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => self::hitungLamaInap($set, $get)),

                        TextInput::make('lama_menginap')
                            ->label('Lama Menginap (Hari)')
                            ->numeric()
                            ->readOnly(),

                        TextInput::make('kartu_akses')
                            ->label('Kartu Akses'),

                        TextInput::make('nomor_rfid')
                            ->label('Nomor RFID (Opsional)')
                            ->unique(ignoreRecord: true),

                    ]),
                ]),

            Section::make('STATUS')
                ->icon('heroicon-o-flag')
                ->description('Status kunjungan tamu.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Select::make('status_kunjungan')
                            ->label('Status Kunjungan')
                            ->options([
                                'Menunggu' => 'Menunggu',
                                'Masuk' => 'Masuk',
                                'Menginap' => 'Menginap',
                                'Keluar' => 'Keluar',
                                'Selesai' => 'Selesai',
                            ])
                            ->default('Menunggu')
                            ->required(),

                    ]),
                ]),

            Section::make('CATATAN')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->description('Catatan tambahan untuk kunjungan ini.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([

                    Textarea::make('catatan')
                        ->label('Catatan/Pesan')
                        ->rows(3),

                ]),
        ]);
    }

    private static function hitungLamaInap(Set $set, Get $get): void
    {
        $checkin = $get('tanggal_checkin');
        $checkout = $get('tanggal_checkout');

        if ($checkin && $checkout) {
            $diff = Carbon::parse($checkin)->diffInDays(Carbon::parse($checkout));
            $set('lama_menginap', $diff);
        } else {
            $set('lama_menginap', null);
        }
    }
}
