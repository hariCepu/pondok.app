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

class PengaturanPortalWali extends Page implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;

    protected static ?string $title = 'Pengaturan Portal Wali';

    protected static string|\UnitEnum|null $navigationGroup = 'Portal Wali';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog8Tooth;

    protected static ?int $navigationSort = 30;

    protected string $view = 'filament.pages.pengaturan-portal-wali';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'portal_status_batas_baik' => Pengaturan::getValue('portal_status_batas_baik', 85),
            'portal_status_batas_perhatian' => Pengaturan::getValue('portal_status_batas_perhatian', 70),
            'portal_status_label_baik' => Pengaturan::getValue('portal_status_label_baik', 'Baik'),
            'portal_status_label_perhatian' => Pengaturan::getValue('portal_status_label_perhatian', 'Perlu Perhatian'),
            'portal_status_label_pembinaan' => Pengaturan::getValue('portal_status_label_pembinaan', 'Perlu Pembinaan'),
            'portal_pelanggaran_tampil_default' => Pengaturan::getValue('portal_pelanggaran_tampil_default', '0'),
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([

                TextInput::make('portal_status_batas_baik')
                    ->label('Batas % Kehadiran untuk Status "Baik"')
                    ->helperText('Persentase kehadiran >= nilai ini -> status "Baik".')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->suffix('%')
                    ->required(),

                TextInput::make('portal_status_batas_perhatian')
                    ->label('Batas % Kehadiran untuk "Perlu Perhatian"')
                    ->helperText('Persentase kehadiran >= nilai ini -> "Perlu Perhatian". Di bawahnya -> "Perlu Pembinaan".')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->suffix('%')
                    ->required(),

                TextInput::make('portal_status_label_baik')
                    ->label('Label Status "Baik"')
                    ->required(),

                TextInput::make('portal_status_label_perhatian')
                    ->label('Label Status "Perlu Perhatian"')
                    ->required(),

                TextInput::make('portal_status_label_pembinaan')
                    ->label('Label Status "Perlu Pembinaan"')
                    ->required(),

                TextInput::make('portal_pelanggaran_tampil_default')
                    ->label('Perilaku Default Pelanggaran (0 = tidak tampil)')
                    ->helperText('Aturan visibilitas pelanggaran ke wali. Nilai default 0 (tidak otomatis tampil).')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(1)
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
            ->title('Pengaturan Portal Wali disimpan')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return MenuAccess::can(static::class);
    }
}
