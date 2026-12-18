<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;

class EmployeeSignature
{
    /**
     * Cari file tanda tangan milik user berdasarkan email.
     */
    public static function pathFor(?string $email): ?string
    {
        if (blank($email)) {
            return null;
        }

        $candidates = [
            public_path('storage/images/ttd_mh_pw/' . $email . '.png'),
            storage_path('app/public/images/ttd_mh_pw/' . $email . '.png'),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Cek apakah user sudah memiliki tanda tangan tersimpan.
     */
    public static function existsFor(?Authenticatable $user): bool
    {
        return $user !== null && static::pathFor($user->email) !== null;
    }
}
