<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EmailOrId implements ValidationRule
{
    /**
     * Nilai valid jika berupa alamat email yang valid atau ID alfanumerik (contoh: 2401005).
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Kolom :attribute harus berupa alamat email yang valid atau ID (contoh: 2401005).');

            return;
        }

        if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        if (preg_match('/^[A-Za-z0-9._-]{1,50}$/', $value)) {
            return;
        }

        $fail('Kolom :attribute harus berupa alamat email yang valid atau ID (contoh: 2401005).');
    }
}
