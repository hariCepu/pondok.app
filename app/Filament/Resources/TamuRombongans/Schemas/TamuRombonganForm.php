<?php

namespace App\Filament\Resources\TamuRombongans\Schemas;

use App\Models\Kamar;
use App\Models\KategoriTamu;
use App\Models\Qrcode;
use App\Support\TamuPenerimaan;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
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
        $isRombongan = fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_ROMBONGAN;

        return $schema->components([

            View::make('tamu-theme'),
            View::make('tamu-header'),

            Section::make('JENIS PENERIMAAN TAMU')
                ->icon('heroicon-o-queue-list')
                ->description('Pilih jenis penerimaan tamu yang akan dicatat.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([
                    Radio::make('jenis_penerimaan')
                        ->label('Jenis Penerimaan')
                        ->options([
                            TamuPenerimaan::JENIS_ROMBONGAN => 'Rombongan',
                            TamuPenerimaan::JENIS_PRIBADI => 'Pribadi / Perorangan',
                        ])
                        ->descriptions([
                            TamuPenerimaan::JENIS_ROMBONGAN => 'Kunjungan bersama ketua dan anggota rombongan, dilengkapi data jumlah tamu, kendaraan, dan QR anggota.',
                            TamuPenerimaan::JENIS_PRIBADI => 'Kunjungan tamu perorangan/individu dengan data identitas, keperluan, dan QR Code tamu.',
                        ])
                        ->default(TamuPenerimaan::JENIS_ROMBONGAN)
                        ->required()
                        ->live()
                        ->extraAttributes(['class' => 'tamu-jenis-grid'])
                        ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                            if (
                                TamuPenerimaan::jenis($state) === TamuPenerimaan::JENIS_ROMBONGAN
                                && ! in_array($get('status_kunjungan'), TamuPenerimaan::STATUS_ROMBONGAN, true)
                            ) {
                                $set('status_kunjungan', 'Menunggu');
                            }
                        })
                        ->disabled(fn (string $operation): bool => $operation === 'edit'),
                ]),

            Section::make('DATA UTAMA')
                ->icon('heroicon-o-user-circle')
                ->description('Informasi utama tamu atau rombongan.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        TextInput::make('nama_rombongan')
                            ->label('Nama Rombongan')
                            ->required($isRombongan)
                            ->visible($isRombongan)
                            ->placeholder('Contoh: Rombongan Majelis ...'),

                        TextInput::make('ketua_rombongan')
                            ->label('Ketua Rombongan')
                            ->required($isRombongan)
                            ->visible($isRombongan),

                        TextInput::make('nomor_hp_ketua')
                            ->label('Nomor HP Ketua')
                            ->tel()
                            ->maxLength(20)
                            ->visible($isRombongan),

                        TextInput::make('jumlah_tamu')
                            ->label('Jumlah Tamu')
                            ->numeric()
                            ->required($isRombongan)
                            ->default(1)
                            ->minValue(1)
                            ->readOnly()
                            ->visible($isRombongan),

                        TextInput::make('jumlah_laki_dewasa')
                            ->label('Laki-laki Dewasa')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->visible($isRombongan),

                        TextInput::make('jumlah_wanita_dewasa')
                            ->label('Wanita Dewasa')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->visible($isRombongan),

                        TextInput::make('jumlah_anak_anak')
                            ->label('Anak-anak / Balita')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->visible($isRombongan),

                        TextInput::make('nama_tamu')
                            ->label('Nama Tamu')
                            ->required(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI)
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                        TextInput::make('nomor_hp')
                            ->label('Nomor HP')
                            ->tel()
                            ->maxLength(20)
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                        Select::make('kategori_tamu_id')
                            ->label('Kategori Tamu')
                            ->options(fn () => KategoriTamu::orderBy('nama')->pluck('nama', 'id'))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                        Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'Laki-laki' => 'Laki-laki',
                                'Perempuan' => 'Perempuan',
                            ])
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                        DatePicker::make('tanggal_kunjungan')
                            ->label('Tanggal Kunjungan')
                            ->default(now())
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                        TimePicker::make('jam_masuk')
                            ->label('Jam Masuk')
                            ->default(now())
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                        TimePicker::make('jam_keluar')
                            ->label('Jam Keluar')
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                        TextInput::make('bertemu_dengan')
                            ->label('Bertemu Dengan')
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                        Textarea::make('keperluan')
                            ->label('Keperluan')
                            ->rows(2)
                            ->columnSpan(['default' => 1, 'md' => 2])
                            ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI),

                    ]),

                    Grid::make(['default' => 1, 'md' => 2])->schema([
                        TextInput::make('asal')
                            ->label(fn (Get $get): string => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI ? 'Asal (Kota/Instansi)' : 'Asal')
                            ->placeholder('Asal daerah / instansi'),
                    ]),
                ]),

            Section::make('TAMBAH ANGGOTA')
                ->icon('heroicon-o-qr-code')
                ->description('Pilih atau scan QR Code anggota rombongan.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->visible($isRombongan)
                ->schema([

                    Grid::make(['default' => 1, 'md' => 3])->schema([

                        Select::make('pilih_qrcode')
                            ->label('Pilih dari QR Code Tersedia')
                            ->options(fn () => Qrcode::whereNull('tamu_id')->pluck('code', 'code'))
                            ->searchable()
                            ->placeholder('Pilih QR Code...')
                            ->live()
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => self::tambahAnggota($state, $set, $get))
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
                        ->afterStateUpdated(fn ($state, Set $set, Get $get) => self::tambahAnggota($state, $set, $get)),

                    Hidden::make('kode_qrcodes'),

                    Html::make(fn (Get $get, $record = null) => self::renderQrCodes($get, $record)),

                ]),

            Section::make('QR CODE')
                ->icon('heroicon-o-qr-code')
                ->description('Pilih QR Code tamu yang tersedia atau scan melalui kamera.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI)
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])
                        ->extraAttributes(['class' => 'tamu-qr-layout-grid'])
                        ->schema([

                            Group::make([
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

                                View::make('scanner-form'),
                            ])->extraAttributes(['class' => 'tamu-qr-select-col']),

                            Group::make([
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
                            ])->extraAttributes(['class' => 'tamu-qr-preview-col']),

                        ]),

                ]),

            Section::make('IDENTITAS')
                ->icon('heroicon-o-identification')
                ->description('Data identitas tamu perorangan.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->visible(fn (Get $get): bool => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI)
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

            Section::make('FOTO PENGUNJUNG')
                ->icon('heroicon-o-camera')
                ->description('Ambil foto pengunjung menggunakan webcam. Foto akan disimpan bersama data penerimaan tamu.')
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
                            ->label(fn (Get $get): string => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI ? 'Kamar Tamu' : 'Kamar')
                            ->options(function (Get $get) {
                                $kategoriTamuId = $get('kategori_tamu_id');
                                $isPribadi = TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI;

                                return Kamar::with('statusKamar')
                                    ->when($isPribadi && $kategoriTamuId, fn ($q) => $q->where('kategori_tamu_id', $kategoriTamuId))
                                    ->get()
                                    ->mapWithKeys(fn ($kamar) => [
                                        $kamar->id => $kamar->nama_kamar.' - '.($kamar->statusKamar?->nama ?? 'Kosong'),
                                    ]);
                            })
                            ->searchable()
                            ->preload()
                            ->disableOptionWhen(fn (string $value, string $label, $record = null) => Kamar::find($value)?->statusKamar?->nama !== 'Kosong'
                                && (! $record || $record->kamar_id != $value)
                            )
                            ->hint(function (Get $get) {
                                $kategoriTamuId = $get('kategori_tamu_id');
                                $isPribadi = TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI;

                                return 'Tersedia: '
                                    .Kamar::whereHas('statusKamar', fn ($q) => $q->where('nama', 'Kosong'))
                                        ->when($isPribadi && $kategoriTamuId, fn ($q) => $q->where('kategori_tamu_id', $kategoriTamuId))
                                        ->count()
                                    .' kamar kosong';
                            })
                            ->placeholder(function (Get $get) {
                                $kategoriTamuId = $get('kategori_tamu_id');
                                $isPribadi = TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI;

                                return Kamar::whereHas('statusKamar', fn ($q) => $q->where('nama', 'Kosong'))
                                    ->when($isPribadi && $kategoriTamuId, fn ($q) => $q->where('kategori_tamu_id', $kategoriTamuId))
                                    ->count() === 0
                                    ? 'Tidak ada kamar kosong'
                                    : 'Pilih kamar...';
                            }),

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
                            ->unique(
                                table: fn (Get $get): string => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI ? 'tamus' : 'tamu_rombongans',
                                ignoreRecord: true,
                            ),

                    ]),
                ]),

            Section::make('KENDARAAN')
                ->icon('heroicon-o-truck')
                ->description('Informasi kendaraan rombongan.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->visible($isRombongan)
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
                ->icon('heroicon-o-flag')
                ->description('Status kunjungan tamu.')
                ->extraAttributes(['class' => 'tamu-card'])
                ->schema([

                    Grid::make(['default' => 1, 'md' => 2])->schema([

                        Select::make('status_kunjungan')
                            ->label('Status Kunjungan')
                            ->options(fn (Get $get) => array_combine(
                                $statuses = TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI
                                    ? TamuPenerimaan::STATUS_PRIBADI
                                    : TamuPenerimaan::STATUS_ROMBONGAN,
                                $statuses,
                            ))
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
                        ->label(fn (Get $get): string => TamuPenerimaan::jenis($get('jenis_penerimaan')) === TamuPenerimaan::JENIS_PRIBADI ? 'Catatan/Pesan' : 'Catatan')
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
            return '<p class="text-gray-400 text-sm tamu-qr-empty">Belum ada anggota. Scan QR atau pilih dari QR Code yang tersedia.</p>';
        }

        $html = '<div class="tamu-qr-member-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px;">';

        foreach ($qrcodes as $i => $code) {
            $qr = QrCodeFacade::format('svg')->size(150)->generate($code);
            $html .= '<div class="tamu-qr-member-card" style="text-align: center; padding: 8px; border: 1px solid #e5e7eb; border-radius: 8px; background: #fff;">';
            $html .= '<div class="tamu-qr-member-title" style="font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Anggota #'.($i + 1).'</div>';
            $html .= $qr;
            $html .= '<div class="tamu-qr-member-code" style="font-size: 10px; color: #9ca3af; margin-top: 4px; word-break: break-all;">'.$code.'</div>';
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
