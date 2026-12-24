<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Обработка и сохранение изображений с генерацией WebP-превью 400 px и 1200 px (раздел 5 ТЗ).
 */
class ImageService
{
    public const MAX_WIDTH_LARGE = 1200;

    public const MAX_WIDTH_THUMB = 400;

    public const MAX_WIDTH_AVATAR = 400;

    public const WEBP_QUALITY = 82;

    /**
     * @var list<string>
     */
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    /**
     * Сохраняет изображение кейса в двух размерах (1200 px и 400 px).
     *
     * @return array{path: string, thumb_path: string}
     */
    public function storeProjectImage(UploadedFile $file, int $projectId): array
    {
        $source = $this->createImageResource($file);

        try {
            $baseName = Str::uuid()->toString();
            $directory = "projects/{$projectId}";

            $large = $this->resizeToMaxWidth($source, self::MAX_WIDTH_LARGE);
            $largePath = $this->encodeAndStore($large, "{$directory}/{$baseName}");
            if ($large !== $source) {
                imagedestroy($large);
            }

            $thumb = $this->resizeToMaxWidth($source, self::MAX_WIDTH_THUMB);
            $thumbPath = $this->encodeAndStore($thumb, "{$directory}/{$baseName}_thumb");
            if ($thumb !== $source) {
                imagedestroy($thumb);
            }

            return [
                'path' => $largePath,
                'thumb_path' => $thumbPath,
            ];
        } finally {
            imagedestroy($source);
        }
    }

    /**
     * Сохраняет аватар пользователя (квадратное/пропорциональное превью до 400 px).
     */
    public function storeAvatar(UploadedFile $file, int $userId): string
    {
        $source = $this->createImageResource($file);

        try {
            $resized = $this->resizeToMaxWidth($source, self::MAX_WIDTH_AVATAR);
            $path = $this->encodeAndStore($resized, "avatars/{$userId}_".Str::random(12));

            if ($resized !== $source) {
                imagedestroy($resized);
            }

            return $path;
        } finally {
            imagedestroy($source);
        }
    }

    /**
     * Удаляет один или несколько файлов с диска public.
     *
     * @param  list<string|null>  $paths
     */
    public function delete(array $paths): void
    {
        $valid = array_values(array_filter($paths, fn (?string $path): bool => filled($path)));

        if ($valid !== []) {
            Storage::disk('public')->delete($valid);
        }
    }

    private function createImageResource(UploadedFile $file): GdImage
    {
        $realPath = $file->getRealPath();

        if ($realPath === false || ! is_file($realPath)) {
            throw new RuntimeException('Не удалось прочитать загруженный файл.');
        }

        $imageInfo = @getimagesize($realPath);
        $mime = $imageInfo['mime'] ?? $file->getMimeType();

        if (! in_array($mime, self::ALLOWED_MIME_TYPES, true)) {
            throw new RuntimeException('Допустимы только изображения JPG, PNG или WebP.');
        }

        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : false,
        };

        if ($image === false) {
            throw new RuntimeException('Не удалось обработать изображение.');
        }

        if ($mime === 'image/jpeg') {
            $image = $this->fixJpegOrientation($image, $realPath);
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        return $image;
    }

    private function fixJpegOrientation(GdImage $image, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = (int) ($exif['Orientation'] ?? 1);

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        if ($rotated !== null && $rotated !== false) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    private function resizeToMaxWidth(GdImage $source, int $maxWidth): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= $maxWidth || $width <= 0 || $height <= 0) {
            return $source;
        }

        $targetWidth = $maxWidth;
        $targetHeight = max(1, (int) round($height * ($maxWidth / $width)));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height
        );

        return $canvas;
    }

    private function encodeAndStore(GdImage $image, string $pathWithoutExtension): string
    {
        ob_start();

        if (function_exists('imagewebp')) {
            $extension = 'webp';
            $saved = imagewebp($image, null, self::WEBP_QUALITY);
        } else {
            $extension = 'jpg';
            $saved = imagejpeg($image, null, self::WEBP_QUALITY);
        }

        $binary = ob_get_clean();

        if (! $saved || ! is_string($binary) || $binary === '') {
            throw new RuntimeException('Не удалось закодировать изображение.');
        }

        $path = "{$pathWithoutExtension}.{$extension}";
        Storage::disk('public')->put($path, $binary);

        return $path;
    }
}
