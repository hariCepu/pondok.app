<?php

namespace App\Filament\Resources\ChecklistKebersihans\Pages;

use App\Filament\Resources\ChecklistKebersihans\ChecklistKebersihanResource;
use App\Models\ChecklistKebersihanItem;
use App\Models\ItemKebersihan;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class CreateChecklistKebersihan extends CreateRecord
{
    protected static string $resource = ChecklistKebersihanResource::class;

    protected array $itemsData = [];

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('kelompok_kebersihan_id')
                    ->label('Kelompok Kebersihan')
                    ->relationship('kelompok', 'nama')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        if (! $state) {
                            $set('items', []);

                            return;
                        }
                        $items = ItemKebersihan::whereHas('fasilitas', fn ($q) => $q->where('kelompok_kebersihan_id', $state))
                            ->with('fasilitas')
                            ->join('fasilitas_kebersihans', 'item_kebersihans.fasilitas_kebersihan_id', '=', 'fasilitas_kebersihans.id')
                            ->orderBy('fasilitas_kebersihans.nama_fasilitas')
                            ->orderBy('item_kebersihans.nama_item')
                            ->select('item_kebersihans.*')
                            ->get();
                        $formItems = $items->map(fn ($i) => [
                            'item_kebersihan_id' => $i->id,
                            'fasilitas_nama' => $i->fasilitas->nama_fasilitas,
                            'item_nama' => $i->nama_item,
                            'is_checked' => false,
                            'catatan' => '',
                        ])->toArray();
                        $set('items', $formItems);
                    }),

                Grid::make(2)->schema([
                    DatePicker::make('tanggal')
                        ->label('Tanggal')
                        ->required()
                        ->default(now()),

                    Select::make('periode')
                        ->label('Periode')
                        ->required()
                        ->default('harian')
                        ->options([
                            'harian' => 'Harian',
                            'mingguan' => 'Mingguan',
                            'bulanan' => 'Bulanan',
                        ]),
                ]),

                TextInput::make('koordinator')
                    ->label('Koordinator / PJ')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('foto')
                    ->label('Foto Bukti')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('kebersihan/foto')
                    ->columnSpanFull(),

                Textarea::make('catatan')
                    ->label('Catatan')
                    ->rows(2),

                Repeater::make('items')
                    ->label('Daftar Pengecekan')
                    ->schema([
                        Hidden::make('item_kebersihan_id'),

                        TextInput::make('fasilitas_nama')
                            ->label('Fasilitas')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('item_nama')
                            ->label('Item')
                            ->disabled()
                            ->dehydrated(false),

                        Checkbox::make('is_checked')
                            ->label('Bersih')
                            ->inline(),

                        TextInput::make('catatan')
                            ->label('Catatan')
                            ->maxLength(255),
                    ])
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columns(4),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->itemsData = $data['items'] ?? [];
        unset($data['items']);

        return $data;
    }

    protected function afterCreate(): void
    {
        foreach ($this->itemsData as $item) {
            ChecklistKebersihanItem::create([
                'checklist_kebersihan_id' => $this->record->id,
                'item_kebersihan_id' => $item['item_kebersihan_id'],
                'is_checked' => $item['is_checked'] ?? false,
                'catatan' => $item['catatan'] ?? '',
            ]);
        }
    }
}
