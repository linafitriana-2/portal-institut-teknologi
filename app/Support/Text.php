<?php

namespace App\Support;

class Text
{
    /**
     * Ubah teks multi-baris (textarea) menjadi array baris yang bersih.
     *
     * @return list<string>
     */
    public static function lines(?string $value): array
    {
        $raw = (string) $value;

        if (trim($raw) === '') {
            return [];
        }

        $parts = preg_split('/\R+/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $line): bool => $line !== ''));
    }

    /**
     * Ubah teks dipisah koma/titik koma/baris menjadi array.
     *
     * @return list<string>
     */
    public static function commaList(?string $value): array
    {
        $raw = (string) $value;

        if (trim($raw) === '') {
            return [];
        }

        $parts = preg_split('/\s*[,;\n]\s*/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $item): bool => $item !== ''));
    }
}
