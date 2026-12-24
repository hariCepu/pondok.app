<?php

namespace App\Filament\Resources\ChecklistKebersihans\Pages;

use App\Filament\Resources\ChecklistKebersihans\ChecklistKebersihanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewChecklistKebersihan extends ViewRecord
{
    protected static string $resource = ChecklistKebersihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
