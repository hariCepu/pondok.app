<?php

namespace App\Filament\Resources\AntrianMakans\Pages;

use App\Filament\Resources\AntrianMakans\AntrianMakanResource;
use App\Models\AntrianMakan;
use App\Models\JadwalMakan;
use App\Models\Santri;
use App\Models\Tamu;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateAntrianMakan extends CreateRecord
{
    protected static string $resource = AntrianMakanResource::class;

    public ?string $qr_value = '';

    public function scanAndSave(string $value): void
    {
        $value = trim($value);
        if (! $value) {
            return;
        }

        $jadwal = JadwalMakan::where('is_active', true)
            ->whereTime('jam_mulai', '<=', now())
            ->whereTime('jam_selesai', '>=', now())
            ->first();

        if (! $jadwal) {
            Notification::make()->title('Tidak ada jadwal aktif')->warning()->send();

            return;
        }

        $santri = Santri::where(function ($q) use ($value) {
            $q->where('qrcode', $value)->orWhere('rfid', $value);
        })->where('aktif', true)->first();

        if ($santri) {
            $exists = AntrianMakan::where('jadwal_makan_id', $jadwal->id)
                ->whereDate('scanned_at', now()->format('Y-m-d'))
                ->where('santri_id', $santri->id)
                ->exists();

            if ($exists) {
                Notification::make()->title("{$santri->nama} sudah tercatat makan")->warning()->send();

                return;
            }

            AntrianMakan::create([
                'jadwal_makan_id' => $jadwal->id,
                'kategori' => 'santri',
                'santri_id' => $santri->id,
                'nama' => $santri->nama,
                'qrcode' => $santri->qrcode,
                'nomor_rfid' => $santri->rfid,
                'scanned_at' => now(),
            ]);

            Notification::make()->title("{$santri->nama} — tercatat makan")->success()->send();
            $this->qr_value = '';

            return;
        }

        $tamu = Tamu::where(function ($q) use ($value) {
            $q->where('qrcode', $value)->orWhere('nomor_rfid', $value);
        })->first();

        if ($tamu) {
            $isVvip = $tamu->kategoriTamu && stripos($tamu->kategoriTamu->nama, 'vip') !== false;
            $kategori = $isVvip ? 'tamu_vvip' : 'tamu_umum';

            $exists = AntrianMakan::where('jadwal_makan_id', $jadwal->id)
                ->whereDate('scanned_at', now()->format('Y-m-d'))
                ->where('tamu_id', $tamu->id)
                ->exists();

            if ($exists) {
                Notification::make()->title("{$tamu->nama_tamu} sudah tercatat makan")->warning()->send();

                return;
            }

            AntrianMakan::create([
                'jadwal_makan_id' => $jadwal->id,
                'kategori' => $kategori,
                'tamu_id' => $tamu->id,
                'nama' => $tamu->nama_tamu,
                'qrcode' => $tamu->qrcode,
                'nomor_rfid' => $tamu->nomor_rfid,
                'scanned_at' => now(),
            ]);

            Notification::make()->title("{$tamu->nama_tamu} — tercatat makan")->success()->send();
            $this->qr_value = '';

            return;
        }

        Notification::make()->title('QR/RFID tidak ditemukan')->danger()->send();
    }
}
