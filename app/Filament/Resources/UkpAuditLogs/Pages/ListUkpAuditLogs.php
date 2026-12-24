<?php

namespace App\Filament\Resources\UkpAuditLogs\Pages;

use App\Filament\Resources\UkpAuditLogs\UkpAuditLogResource;
use Filament\Resources\Pages\ListRecords;

class ListUkpAuditLogs extends ListRecords
{
    protected static string $resource = UkpAuditLogResource::class;
}