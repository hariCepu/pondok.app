<?php

namespace App\Filament\Resources\TamuRombongans\Schemas;

use App\Models\Kamar;
use App\Models\Qrcode;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;

class TamuRombonganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('DATA ROMBONGAN')
                ->schema([

                    Grid::make(['default' => 1, 'md' => 3])->schema([

                        TextInput::make('nama_rombongan')
                            ->label('Nama Rombongan')
                            ->required()
                            ->columnSpan(2),

                        TextInput::make('ketua_rombongan')
                            ->label('Ketua Rombongan')
                            ->required(),

                        TextInput::make('nomor_hp_ketua')
                            ->label('Nomor HP Ketua')
                            ->tel()
                            ->maxLength(20),

                        TextInput::make('asal')
                            ->label('Asal')
                            ->placeholder('Asal daerah / instansi'),

                        TextInput::make('jumlah_tamu')
                            ->label('Jumlah Tamu')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(1)
                            ->readOnly(),

                        TextInput::make('jumlah_laki_dewasa')
                            ->label('Laki-laki Dewasa')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        TextInput::make('jumlah_wanita_dewasa')
                            ->label('Wanita Dewasa')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        TextInput::make('jumlah_anak_anak')
                            ->label('Anak-anak / Balita')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                    ]),
                ]),

            Section::make('TAMBAH ANGGOTA')
                ->schema([

                    Grid::make(['default' => 1, 'md' => 3])->schema([

                        Select::make('pilih_qrcode')
                            ->label('Pilih dari QR Code Tersedia')
                            ->options(fn () => Qrcode::whereNull('tamu_id')->pluck('code', 'code'))
                            ->searchable()
                            ->placeholder('Pilih QR Code...')
                            ->live()
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => self::tambahAnggota($state, $set, $get)
                            )
                            ->hint(fn () => 'Tersedia: '.Qrcode::whereNull('tamu_id')->count())
                            ->suffixActions([
                                Action::make('refresh_qr')
                                    ->icon('heroicon-o-arrow-path')
                                    ->label('Refresh')
                                    ->action(fn (Set $set) => $set('pilih_qrcode', null)),
                            ]),

                        View::make('scanner-rombongan'),

                    ]),

                    TextInput::make('scanned_qr_code')
                        ->hidden()
                        ->live()
                        ->afterStateUpdated(fn ($state, Set $set, Get $get) => self::tambahAnggota($state, $set, $get)
                        ),

                    Html::make(fn (Get $get, $record = null) => self::renderQrCodes($get, $record)),

                ]),

            Section::make('STATUS MENGINAP')
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Toggle::make('status_menginap')
                            ->label('Menginap?')
                            ->live(),

                    ]),
                ]),

            Section::make('INAP')
                ->visible(fn (Get $get): bool => $get('status_menginap'))
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Select::make('kamar_id')
                            ->label('Kamar')
                            ->options(fn ($record = null) => Kamar::with('statusKamar')
                                ->get()
                                ->mapWithKeys(fn ($kamar) => [
                                    $kamar->id => $kamar->nama_kamar.' - '.($kamar->statusKamar?->nama ?? 'Kosong'),
                                ]))
                            ->searchable()
                            ->preload()
                            ->disableOptionWhen(fn (string $value, string $label, $record = null) => Kamar::find($value)?->statusKamar?->nama !== 'Kosong'
                                && (! $record || $record->kamar_id != $value)
                            )
                            ->hint(fn () => 'Tersedia: '.Kamar::whereHas('statusKamar', fn ($q) => $q->where('nama', 'Kosong'))->count().' kamar kosong')
                            ->placeholder(fn () => 'Pilih kamar...'),

                        DatePicker::make('tanggal_checkin')
                            ->label('Tanggal Check-in')
                            ->live()
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => self::hitungLamaInap($set, $get)
                            ),

                        DatePicker::make('tanggal_checkout')
                            ->label('Tanggal Check-out')
                            ->live()
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => self::hitungLamaInap($set, $get)
                            ),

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

            Section::make('KENDARAAN')
                ->schema([

                    Grid::make(['default' => 1, 'md' => 3])->schema([

                        TextInput::make('jumlah_bus')
                            ->label('Jumlah Bus')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        TextInput::make('jumlah_mobil')
                            ->label('Jumlah Mobil')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                    ]),

                    Textarea::make('nomor_polisi')
                        ->label('Nomor Polisi Kendaraan')
                        ->placeholder('Contoh: AB 1234 CD, B 5678 EF (pisahkan dengan koma)')
                        ->rows(3),

                ]),

            Section::make('STATUS')
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Select::make('status_kunjungan')
                            ->label('Status Kunjungan')
                            ->options([
                                'Menunggu' => 'Menunggu',
                                'Masuk' => 'Masuk',
                                'Selesai' => 'Selesai',
                            ])
                            ->default('Menunggu')
                            ->required(),

                    ]),
                ]),

            Section::make('CATATAN')
                ->schema([

                    Textarea::make('catatan')
                        ->label('Catatan')
                        ->rows(3),

                ]),
        ]);
    }

    protected static function tambahAnggota(?string $code, Set $set, Get $get): void
    {
        if (! $code) {
            return;
        }

        $existing = $get('kode_qrcodes') ?? [];
        if (in_array($code, $existing)) {
            $set('pilih_qrcode', null);

            return;
        }

        $existing[] = $code;
        $set('kode_qrcodes', $existing);
        $set('jumlah_tamu', count($existing));
        $set('pilih_qrcode', null);
        $set('scanned_qr_code', null);
    }

    protected static function renderQrCodes(Get $get, $record = null): string
    {
        $qrcodes = $get('kode_qrcodes') ?? [];

        if ($record && empty($qrcodes)) {
            $qrcodes = $record->kode_qrcodes ?? [];
        }

        if (empty($qrcodes)) {
            return '<p class="text-gray-400 text-sm">Belum ada anggota. Scan QR atau pilih dari QR Code yang tersedia.</p>';
        }

        $html = '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px;">';

        foreach ($qrcodes as $i => $code) {
            $qr = QrCodeFacade::format('svg')->size(150)->generate($code);
            $html .= '<div style="text-align: center; padding: 8px; border: 1px solid #e5e7eb; border-radius: 8px; background: #fff;">';
            $html .= '<div style="font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Anggota #'.($i + 1).'</div>';
            $html .= $qr;
            $html .= '<div style="font-size: 10px; color: #9ca3af; margin-top: 4px; word-break: break-all;">'.$code.'</div>';
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }

    protected static function hitungLamaInap(Set $set, Get $get): void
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
