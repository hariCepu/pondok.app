<?php

namespace App\Support;

use App\Models\Tamu;
use App\Models\TamuRombongan;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TamuPenerimaan
{
    public const JENIS_ROMBONGAN = 'rombongan';

    public const JENIS_PRIBADI = 'pribadi';

    public const STATUS_ROMBONGAN = ['Menunggu', 'Masuk', 'Selesai'];

    public const STATUS_PRIBADI = ['Menunggu', 'Masuk', 'Menginap', 'Keluar', 'Selesai'];

    public const FOTO_DISK = 'public';

    public const FOTO_DIR = 'tamu/foto';

    public const FOTO_MAX_BYTES = 5 * 1024 * 1024;

    public static function jenis(?string $value): string
    {
        return $value === self::JENIS_PRIBADI ? self::JENIS_PRIBADI : self::JENIS_ROMBONGAN;
    }

    public static function isDataUrl(?string $value): bool
    {
        return is_string($value) && str_starts_with($value, 'data:image/');
    }

    public static function isPathFotoValid(?string $path): bool
    {
        return is_string($path)
            && preg_match('#^tamu/foto/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.(jpg|png|webp)$#i', $path) === 1;
    }

    protected static function gagalFoto(string $message): never
    {
        throw ValidationException::withMessages([
            'data.foto' => $message,
        ]);
    }

    /**
     * Menyiapkan foto tanpa menghapus foto lama. Penghapusan foto lama
     * dilakukan setelah transaksi database berhasil di-commit.
     */
    public static function siapkanFoto(?string $value, ?string $oldPath = null): ?string
    {
        if (blank($value)) {
            return null;
        }

        if (! is_string($value)) {
            self::gagalFoto('Data foto tidak valid. Silakan ambil ulang foto.');
        }

        if (! str_starts_with($value, 'data:image/')) {
            if ($oldPath !== null && $value === $oldPath && self::isPathFotoValid($value)) {
                return $value;
            }

            self::gagalFoto('Data foto tidak valid. Silakan ambil ulang foto.');
        }

        if (! preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/is', $value, $matches)) {
            self::gagalFoto('Format foto harus JPG, PNG, atau WEBP.');
        }

        if (strlen($matches[2]) > (int) ceil(self::FOTO_MAX_BYTES * 4 / 3) + 4) {
            self::gagalFoto('Ukuran foto maksimal 5 MB.');
        }

        $binary = base64_decode($matches[2], true);

        if ($binary === false || $binary === '') {
            self::gagalFoto('Data foto tidak valid. Silakan ambil ulang foto.');
        }

        if (strlen($binary) > self::FOTO_MAX_BYTES) {
            self::gagalFoto('Ukuran foto maksimal 5 MB.');
        }

        $imageInfo = @getimagesizefromstring($binary);

        $allowedTypes = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
        ];

        if ($imageInfo === false || ! isset($allowedTypes[$imageInfo[2]])) {
            self::gagalFoto('Format foto harus JPG, PNG, atau WEBP.');
        }

        $extension = $allowedTypes[$imageInfo[2]];
        $path = self::FOTO_DIR.'/'.Str::uuid().'.'.$extension;

        if (! Storage::disk(self::FOTO_DISK)->put($path, $binary)) {
            self::gagalFoto('Gagal menyimpan foto. Silakan coba lagi.');
        }

        return $path;
    }

    public static function hapusFoto(?string $path): void
    {
        if (! self::isPathFotoValid($path)) {
            return;
        }

        $disk = Storage::disk(self::FOTO_DISK);

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public static function payloadPribadi(array $data, ?string $oldFoto = null): array
    {
        $payload = Arr::only($data, (new Tamu)->getFillable());

        if (! in_array($payload['status_kunjungan'] ?? null, self::STATUS_PRIBADI, true)) {
            $payload['status_kunjungan'] = 'Menunggu';
        }

        $payload['status_menginap'] = (bool) ($payload['status_menginap'] ?? false);
        $payload['foto'] = self::siapkanFoto($data['foto'] ?? null, $oldFoto);

        return $payload;
    }

    public static function payloadRombongan(array $data, ?string $oldFoto = null, ?int $fallbackJumlahTamu = null): array
    {
        $payload = Arr::only($data, (new TamuRombongan)->getFillable());

        if (! in_array($payload['status_kunjungan'] ?? null, self::STATUS_ROMBONGAN, true)) {
            $payload['status_kunjungan'] = 'Menunggu';
        }

        $payload['status_menginap'] = (bool) ($payload['status_menginap'] ?? false);

        $kodeQrcodes = is_array($data['kode_qrcodes'] ?? null) ? $data['kode_qrcodes'] : [];
        $payload['kode_qrcodes'] = $kodeQrcodes;

        $jumlahTamu = count($kodeQrcodes) > 0
            ? count($kodeQrcodes)
            : (int) ($data['jumlah_tamu'] ?? $fallbackJumlahTamu ?? 1);

        $payload['jumlah_tamu'] = max(1, $jumlahTamu);

        foreach (['jumlah_laki_dewasa', 'jumlah_wanita_dewasa', 'jumlah_anak_anak', 'jumlah_bus', 'jumlah_mobil'] as $field) {
            $payload[$field] = (int) ($payload[$field] ?? 0);
        }

        $payload['foto'] = self::siapkanFoto($data['foto'] ?? null, $oldFoto);

        return $payload;
    }
}
