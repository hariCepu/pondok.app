<?php

namespace App\Services;

use App\Models\Santri;

class RfidService
{
    public static function assign($santriId, $rfid, $status = 'aktif')
    {
        // cek duplicate RFID
        $exists = Santri::where('rfid', $rfid)->first();

        if ($exists && $exists->id != $santriId) {
            throw new \Exception('RFID sudah dipakai santri lain');
        }

        return Santri::where('id', $santriId)->update([
            'rfid' => $rfid,
            'rfid_status' => $status,
        ]);
    }

    public static function remove($santriId)
    {
        return Santri::where('id', $santriId)->update([
            'rfid' => null,
            'rfid_status' => 'nonaktif',
        ]);
    }
}