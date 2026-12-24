<?php

namespace App\Filament\Resources\ChecklistKebersihans\Pages;

use App\Filament\Resources\ChecklistKebersihans\ChecklistKebersihanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditChecklistKebersihan extends EditRecord
{
    protected static string $resource = ChecklistKebersihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
