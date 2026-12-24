<?php

namespace App\Models;

use App\Support\TamuPenerimaan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Tamu extends Model
{
    protected $table = 'tamus';

    protected $fillable = [
        'nama_tamu',
        'nomor_hp',
        'asal',
        'jenis_kelamin',
        'tanggal_kunjungan',
        'jam_masuk',
        'jam_keluar',
        'keperluan',
        'bertemu_dengan',
        'status_menginap',
        'jenis_identitas',
        'nomor_identitas',
        'kamar_tamu',
        'kamar_id',
        'kategori_tamu_id',
        'tanggal_checkin',
        'tanggal_checkout',
        'lama_menginap',
        'kartu_akses',
        'nomor_rfid',
        'qrcode',
        'status_kunjungan',
        'catatan',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'status_menginap' => 'boolean',
            'tanggal_kunjungan' => 'date',
            'tanggal_checkin' => 'date',
            'tanggal_checkout' => 'date',
        ];
    }

    public function qrcodes()
    {
        return $this->hasMany(Qrcode::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function kategoriTamu()
    {
        return $this->belongsTo(KategoriTamu::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tamu) {
            if ($tamu->qrcode && static::where('qrcode', $tamu->qrcode)->exists()) {
                $tamu->qrcode = null;
            }

            if (!$tamu->qrcode) {
                $used = static::whereNotNull('qrcode')->pluck('qrcode')->toArray();
                $available = Qrcode::whereNull('tamu_id')
                    ->when($used, fn ($q) => $q->whereNotIn('code', $used))
                    ->first();

                if ($available) {
                    $tamu->qrcode = $available->code;
                } else {
                    $tamu->qrcode = 'TAMU-' . Str::lower(Str::random(12));
                }
            }
        });

        static::created(function ($tamu) {
            if ($tamu->qrcode) {
                $existing = Qrcode::where('code', $tamu->qrcode)->whereNull('tamu_id')->first();
                if ($existing) {
                    $existing->update([
                        'tamu_id' => $tamu->id,
                        'generated_at' => now(),
                    ]);
                } else {
                    $tamu->qrcodes()->create([
                        'code' => $tamu->qrcode,
                        'tamu_id' => $tamu->id,
                        'status' => 'aktif',
                        'generated_at' => now(),
                    ]);
                }
            }

            if ($tamu->kamar_id) {
                static::updateStatusKamar($tamu->kamar_id, 'Ada Tamu');
            }
        });

        static::updated(function ($tamu) {
            if ($tamu->wasChanged('kamar_id')) {
                $oldKamarId = $tamu->getOriginal('kamar_id');
                if ($oldKamarId) {
                    static::updateStatusKamar($oldKamarId, 'Kosong');
                }
                if ($tamu->kamar_id) {
                    static::updateStatusKamar($tamu->kamar_id, 'Ada Tamu');
                }
            }

            if ($tamu->wasChanged('foto')) {
                $oldFoto = $tamu->getOriginal('foto');

                if ($oldFoto && $oldFoto !== $tamu->foto) {
                    DB::afterCommit(fn () => TamuPenerimaan::hapusFoto($oldFoto));
                }
            }
        });

        static::deleted(function ($tamu) {
            if ($tamu->kamar_id) {
                static::updateStatusKamar($tamu->kamar_id, 'Kosong');
            }

            if ($tamu->foto) {
                DB::afterCommit(fn () => TamuPenerimaan::hapusFoto($tamu->foto));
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
