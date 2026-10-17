<?php

namespace App\Actions;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class StoreUploadedImage
{
    /**
     * Shrink an uploaded image to fit within the given width, re-encode it as WebP (which also
     * strips metadata such as GPS location) and store it on the media disk.
     *
     * @return string the stored path
     */
    public function __invoke(UploadedFile $file, string $directory, int $maxWidth = 1600): string
    {
        $image = imagecreatefromstring((string) file_get_contents($file->getRealPath()));

        if ($image === false) {
            throw new RuntimeException('The uploaded file is not a readable image.');
        }

        if (imagesx($image) > $maxWidth) {
            $image = imagescale($image, $maxWidth);
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, 82);
        $contents = (string) ob_get_clean();

        $path = trim($directory, '/').'/'.Str::uuid().'.webp';

        Storage::disk(config('filesystems.media_disk'))->put($path, $contents, 'public');

        return $path;
    }
}
