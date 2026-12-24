<?php

namespace App\Filament\Resources\StatusKamars\Schemas;

use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;

class StatusKamarInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('DATA STATUS KAMAR')
                    ->schema([
                        Html::make(fn ($record) => '
                            <div style="overflow-x: auto;">
                                <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                                    <thead>
                                        <tr>
                                            <th style="border: 1px solid #cbd5e1; padding: 10px 12px; background-color: #e2e8f0; font-weight: 700; text-align: left; color: #1e293b; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Field</th>
                                            <th style="border: 1px solid #cbd5e1; padding: 10px 12px; background-color: #e2e8f0; font-weight: 700; text-align: left; color: #1e293b; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">ID</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->id).'</td>
                                        </tr>
                                        <tr style="background-color: #f8fafc;">
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">NAMA STATUS</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->nama).'</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">WARNA</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">
                                                <span style="display: inline-block; width: 20px; height: 20px; background-color: '.e($record->warna ?? '#cccccc').'; border-radius: 4px; vertical-align: middle; margin-right: 8px;"></span>'.e($record->warna).'
                                            </td>
                                        </tr>
                                        <tr style="background-color: #f8fafc;">
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">DIBUAT</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->created_at?->format('d M Y H:i:s')).'</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">DIUPDATE</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->updated_at?->format('d M Y H:i:s')).'</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        '),
                    ]),
            ]);
    }
}
