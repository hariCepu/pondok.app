<?php

namespace App\Filament\Resources\Kamars\Schemas;

use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;

class KamarInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('DATA KAMAR')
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
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">NAMA KAMAR</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->nama_kamar).'</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">TIPE KAMAR</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->tipeKamar?->nama).'</td>
                                        </tr>
                                        <tr style="background-color: #f8fafc;">
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">STATUS KAMAR</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">
                                                <span style="display: inline-block; width: 12px; height: 12px; background-color: '.e($record->statusKamar?->warna ?? '#cccccc').'; border-radius: 50%; vertical-align: middle; margin-right: 6px;"></span>'.e($record->statusKamar?->nama).'
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">KATEGORI TAMU</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->kategoriTamu?->nama).'</td>
                                        </tr>
                                        <tr style="background-color: #f8fafc;">
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">KETERANGAN</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->keterangan).'</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; font-weight: 600; color: #475569; white-space: nowrap;">DIBUAT</td>
                                            <td style="border: 1px solid #cbd5e1; padding: 10px 12px; color: #0f172a;">'.e($record->created_at?->format('d M Y H:i:s')).'</td>
                                        </tr>
                                        <tr style="background-color: #f8fafc;">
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
