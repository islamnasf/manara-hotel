<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores an uploaded photo as an optimised WebP on the public disk.
 * GD only, so the project needs no paid service or extra binary.
 */
class ImageService
{
    public function store(UploadedFile $file, string $directory, int $maxWidth = 1800, ?int $maxHeight = null): string
    {
        $maxHeight ??= (int) round($maxWidth * 1.35);

        $contents = file_get_contents($file->getRealPath());

        if ($contents === false || $contents === '') {
            throw new RuntimeException('The uploaded file could not be read.');
        }

        $source = @imagecreatefromstring($contents);

        if ($source === false) {
            throw new RuntimeException('The uploaded file is not a supported image.');
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $ratio = min($maxWidth / $width, $maxHeight / $height, 1);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefilledrectangle($canvas, 0, 0, $newWidth, $newHeight, $transparent);
        imagealphablending($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $path = trim($directory, '/').'/'.Str::random(20).'.webp';

        ob_start();
        imagewebp($canvas, null, 84);
        $encoded = ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($source);

        if ($encoded === false || $encoded === '') {
            throw new RuntimeException('The image could not be encoded.');
        }

        Storage::disk(config('hotel.upload_disk'))->put($path, $encoded);

        return $path;
    }

    public function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $disk = Storage::disk(config('hotel.upload_disk'));

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
