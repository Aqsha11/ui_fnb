<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

/**
 * Aturan kata sandi baru di seluruh pabalu.id (registrasi, atur ulang, panel admin).
 * Daftar centang di layar (partials/password-checklist) mengikuti aturan yang sama.
 */
class PasswordPolicy
{
    public const MIN = 8;

    public static function rule(): Password
    {
        return Password::min(self::MIN)->mixedCase()->numbers()->symbols();
    }

    /** @return array<string, string> */
    public static function messages(string $field = 'password'): array
    {
        return [
            $field . '.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            $field . '.min' => 'Kata sandi minimal :min karakter.',
            $field . '.mixed' => 'Kata sandi harus berisi huruf kapital dan huruf kecil.',
            $field . '.numbers' => 'Kata sandi harus berisi angka.',
            $field . '.symbols' => 'Kata sandi harus berisi simbol, misalnya ! @ # atau *.',
        ];
    }
}
