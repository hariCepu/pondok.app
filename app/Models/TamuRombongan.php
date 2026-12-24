<?php

namespace App\Models;

use App\Models\Kamar;
use App\Models\StatusKamar;
use App\Support\TamuPenerimaan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TamuRombongan extends Model
{
    protected $table = 'tamu_rombongans';

    protected $fillable = [
        'booking_kunjungan_id',
        'nama_rombongan',
        'ketua_rombongan',
        'nomor_hp_ketua',
        'asal',
        'jumlah_tamu',
        'jumlah_laki_dewasa',
        'jumlah_wanita_dewasa',
        'jumlah_anak_anak',
        'status_menginap',
        'kamar_id',
        'tanggal_checkin',
        'tanggal_checkout',
        'lama_menginap',
        'kartu_akses',
        'nomor_rfid',
        'jumlah_bus',
        'jumlah_mobil',
        'nomor_polisi',
        'kode_qrcodes',
        'status_kunjungan',
        'catatan',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'kode_qrcodes' => 'array',
            'status_menginap' => 'boolean',
            'jumlah_tamu' => 'integer',
            'jumlah_laki_dewasa' => 'integer',
            'jumlah_wanita_dewasa' => 'integer',
            'jumlah_anak_anak' => 'integer',
            'jumlah_bus' => 'integer',
            'jumlah_mobil' => 'integer',
            'tanggal_checkin' => 'date',
            'tanggal_checkout' => 'date',
        ];
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function bookingKunjungan()
    {
        return $this->belongsTo(BookingKunjungan::class);
    }

    protected static function booted(): void
    {
        static::created(function ($rombongan) {
            if ($rombongan->kamar_id && $rombongan->status_menginap) {
                static::updateStatusKamar($rombongan->kamar_id, 'Ada Tamu');
            }
        });

        static::updated(function ($rombongan) {
            if ($rombongan->wasChanged('kamar_id') || $rombongan->wasChanged('status_menginap')) {
                $oldKamarId = $rombongan->getOriginal('kamar_id');
                $oldMenginap = $rombongan->getOriginal('status_menginap');

                if ($oldKamarId && ($oldMenginap || $rombongan->wasChanged('kamar_id'))) {
                    static::updateStatusKamar($oldKamarId, 'Kosong');
                }
                if ($rombongan->kamar_id && $rombongan->status_menginap) {
                    static::updateStatusKamar($rombongan->kamar_id, 'Ada Tamu');
                }
            }

            if ($rombongan->wasChanged('foto')) {
                $oldFoto = $rombongan->getOriginal('foto');

                if ($oldFoto && $oldFoto !== $rombongan->foto) {
                    DB::afterCommit(fn () => TamuPenerimaan::hapusFoto($oldFoto));
                }
            }
        });

        static::deleted(function ($rombongan) {
            if ($rombongan->kamar_id && $rombongan->status_menginap) {
                static::updateStatusKamar($rombongan->kamar_id, 'Kosong');
            }

            if ($rombongan->foto) {
                DB::afterCommit(fn () => TamuPenerimaan::hapusFoto($rombongan->foto));
            }
        });
    }

    protected static function updateStatusKamar(int $kamarId, string $statusNama): void
    {
        $status = StatusKamar::where('nama', $statusNama)->first();
        if ($status) {
            Kamar::where('id', $kamarId)->update(['status_kamar_id' => $status->id]);
        }
    }
}
