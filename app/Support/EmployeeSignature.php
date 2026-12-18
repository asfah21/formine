<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;

class EmployeeSignature
{
    /**
     * Direktori tempat file tanda tangan disimpan.
     */
    protected static function directories(): array
    {
        return [
            public_path('storage/images/ttd_mh_pw'),
            storage_path('app/public/images/ttd_mh_pw'),
        ];
    }

    /**
     * Cari file tanda tangan milik user berdasarkan email.
     * Pencarian case-insensitive agar email berhuruf besar/kecil tetap cocok.
     */
    public static function pathFor(?string $email): ?string
    {
        $email = trim((string) $email);

        if ($email === '') {
            return null;
        }

        $expectedName = $email . '.png';

        foreach (static::directories() as $directory) {
            if (! is_dir($directory)) {
                continue;
            }

            // Bandingkan dengan nama file asli di disk (case-insensitive)
            // agar nama yang dikembalikan selalu sesuai huruf yang tersimpan.
            foreach (glob($directory . DIRECTORY_SEPARATOR . '*.png') ?: [] as $file) {
                if (
                    strcasecmp(basename($file), $expectedName) === 0 &&
                    is_file($file) &&
                    filesize($file) > 0
                ) {
                    return $file;
                }
            }
        }

        return null;
    }

    /**
     * Nama file tanda tangan yang benar-benar ada di disk (mis. "email.png").
     */
    public static function filenameFor(?string $email): ?string
    {
        $path = static::pathFor($email);

        return $path !== null ? basename($path) : null;
    }

    /**
     * Hapus semua file tanda tangan milik user berdasarkan email.
     * Mengembalikan true jika minimal satu file berhasil dihapus.
     */
    public static function deleteFor(?string $email): bool
    {
        $email = trim((string) $email);

        if ($email === '') {
            return false;
        }

        $expectedName = $email . '.png';
        $deleted = false;

        foreach (static::directories() as $directory) {
            if (! is_dir($directory)) {
                continue;
            }

            foreach (glob($directory . DIRECTORY_SEPARATOR . '*.png') ?: [] as $file) {
                if (
                    strcasecmp(basename($file), $expectedName) === 0 &&
                    is_file($file)
                ) {
                    if (@unlink($file)) {
                        $deleted = true;
                    }
                }
            }
        }

        return $deleted;
    }

    /**
     * Cek apakah user sudah memiliki tanda tangan tersimpan.
     */
    public static function existsFor(?Authenticatable $user): bool
    {
        return $user !== null && static::pathFor($user->email) !== null;
    }
}
