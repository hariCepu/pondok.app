<?php

namespace App\Filament\Pages;

use App\Models\Pengaturan;
use App\Support\MenuAccess;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;

class PengaturanMonitoring extends Page implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;

    protected static ?string $title = 'Pengaturan Monitoring';

    protected static string|\UnitEnum|null $navigationGroup = 'Monitoring Kegiatan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 20;

    protected string $view = 'filament.pages.pengaturan-monitoring';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'monitoring_ambang_absensi' => Pengaturan::getValue('monitoring_ambang_absensi', 3),
            'monitoring_ambang_pelanggaran' => Pengaturan::getValue('monitoring_ambang_pelanggaran', 2),
            'monitoring_hari_terakhir' => Pengaturan::getValue('monitoring_hari_terakhir', 7),
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                TextInput::make('monitoring_ambang_absensi')
                    ->label('Ambang Absensi (Tidak Hadir / Terlambat)')
                    ->helperText('Jumlah ketidakhadiran/terlambat agar santri masuk daftar "Perlu Perhatian".')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('monitoring_ambang_pelanggaran')
                    ->label('Ambang Pelanggaran')
                    ->helperText('Jumlah pelanggaran agar santri masuk daftar "Perlu Perhatian".')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('monitoring_hari_terakhir')
                    ->label('Jumlah Hari Terakhir (Periode Pengamatan)')
                    ->helperText('Rentang hari terakhir yang dihitung untuk pemantauan.')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        DB::transaction(function () use ($data) {
            foreach ($data as $key => $value) {
                Pengaturan::setValue($key, $value);
            }
        });

        Notification::make()
            ->title('Pengaturan Monitoring disimpan')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
