<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Abstraksi penyimpanan media agar mudah dipindahkan dari disk lokal
 * ke Supabase Storage (S3) melalui konfigurasi FILESYSTEM_DISK.
 */
class Media
{
    public static function disk(): string
    {
        $disk = (string) config('filesystems.default', 'public');

        // Disk "local" Laravel menyimpan berkas di storage/app/private sehingga
        // tidak dapat diakses publik. Untuk unggahan gambar kita gunakan disk public.
        return $disk === 'local' ? 'public' : $disk;
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, self::disk());
    }

    public static function delete(?string $path): void
    {
        if (self::isManaged($path)) {
            Storage::disk(self::disk())->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//', '/'])) {
            return $path;
        }

        // Gambar bawaan proyek (hasil seeder) berada di public/images.
        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(self::disk())->url($path);
    }

    public static function isManaged(?string $path): bool
    {
        if ($path === null || trim($path) === '') {
            return false;
        }

        return ! Str::startsWith($path, ['http://', 'https://', '//', '/', 'images/']);
    }
}
