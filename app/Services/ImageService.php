<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

class ImageService
{
    /**
     * Re-encodes the uploaded image and stores it under public/uploads.
     * Re-encoding normalises the file and strips any embedded payload.
     * The output format follows whatever encoder the host's GD build supports.
     */
    public static function store(UploadedFile $file, string $folder = 'products', int $maxWidth = 1600): string
    {
        $path = $file->getRealPath();
        $info = @getimagesize($path);
        if (! $info) {
            throw new RuntimeException('Invalid image file');
        }

        $readers = [
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
            'image/gif' => 'imagecreatefromgif',
        ];

        $reader = $readers[$info['mime'] ?? ''] ?? null;
        if (! $reader || ! function_exists($reader)) {
            throw new RuntimeException('Unsupported image type');
        }

        $src = @$reader($path);
        if (! $src) {
            throw new RuntimeException('Could not read image');
        }

        $w = imagesx($src);
        $h = imagesy($src);

        if ($w > $maxWidth) {
            $nw = $maxWidth;
            $nh = max(1, (int) round($h * $maxWidth / $w));
            $resized = imagecreatetruecolor($nw, $nh);
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($src);
            $src = $resized;
            $w = $nw;
            $h = $nh;
        }

        $canvas = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopy($canvas, $src, 0, 0, 0, 0, $w, $h);

        $dir = public_path('uploads/'.$folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        [$extension, $writer] = static::encoder();
        $name = Str::random(24).'.'.$extension;
        $target = $dir.'/'.$name;

        if ($extension === 'png') {
            imagepng($canvas, $target, 9);
        } else {
            $writer($canvas, $target, 88);
        }

        imagedestroy($canvas);
        imagedestroy($src);

        return 'uploads/'.$folder.'/'.$name;
    }

    /** @return array{0: string, 1: callable} */
    protected static function encoder(): array
    {
        if (function_exists('imagejpeg')) {
            return ['jpg', 'imagejpeg'];
        }
        if (function_exists('imagewebp')) {
            return ['webp', 'imagewebp'];
        }
        if (function_exists('imagepng')) {
            return ['png', 'imagepng'];
        }

        throw new RuntimeException('No image encoder is available on this server');
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }
        $full = realpath(public_path($relativePath));
        $base = realpath(public_path('uploads'));
        if ($full && $base && str_starts_with($full, $base) && is_file($full)) {
            @unlink($full);
        }
    }
}
