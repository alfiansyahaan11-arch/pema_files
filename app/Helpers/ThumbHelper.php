<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

/**
 * Membuat thumbnail kecil (sekali saja, lalu disimpan) dari gambar di disk "public".
 * Dipakai untuk daftar admin agar tidak memuat foto ukuran asli yang berat.
 */
class ThumbHelper
{
    /** URL thumbnail; jika gagal dibuat, kembali ke URL gambar asli. */
    public static function url(?string $path, int $width = 320): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }

        $thumbPath = 'thumbs/' . $width . '/' . $path;
        $disk = Storage::disk('public');

        if (! $disk->exists($thumbPath)) {
            try {
                if (! self::make($disk->path($path), $disk->path($thumbPath), $width)) {
                    return asset('storage/' . $path);
                }
            } catch (\Throwable $e) {
                return asset('storage/' . $path);
            }
        }

        return asset('storage/' . $thumbPath);
    }

    private static function make(string $src, string $dest, int $width): bool
    {
        if (! is_file($src) || ! function_exists('imagecreatetruecolor')) {
            return false;
        }

        $info = @getimagesize($src);
        if (! $info) {
            return false;
        }
        [$w, $h, $type] = $info;

        $img = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($src),
            IMAGETYPE_PNG  => @imagecreatefrompng($src),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false,
            default        => false,
        };
        if (! $img) {
            return false;
        }

        // Jangan perbesar gambar yang sudah kecil
        $newW = min($width, $w);
        $newH = (int) round($h * $newW / $w);
        $thumb = imagecreatetruecolor($newW, $newH);

        if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
        }
        imagecopyresampled($thumb, $img, 0, 0, 0, 0, $newW, $newH, $w, $h);

        if (! is_dir(dirname($dest))) {
            mkdir(dirname($dest), 0755, true);
        }

        $ok = match ($type) {
            IMAGETYPE_PNG  => imagepng($thumb, $dest, 7),
            IMAGETYPE_WEBP => imagewebp($thumb, $dest, 78),
            default        => imagejpeg($thumb, $dest, 78),
        };

        imagedestroy($img);
        imagedestroy($thumb);

        return (bool) $ok;
    }
}
