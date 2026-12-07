<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class CmsImages
{
    public const FILE_PATTERN = '[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}';

    public function optimize(string $source, string $field, int $maxEdge): string
    {
        if (! function_exists('imagewebp') || ! (imagetypes() & IMG_WEBP)) {
            $this->reject($field, 'Activa GD con soporte WebP en el servidor.');
        }

        $info = @getimagesize($source);
        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
            || $info[0] * $info[1] > 12_000_000 || filesize($source) > 8 * 1024 * 1024) {
            $this->reject($field, 'Usa una imagen JPEG, PNG o WebP de hasta 8 MB y 12 megapíxeles.');
        }

        $image = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
            IMAGETYPE_PNG => @imagecreatefrompng($source),
            IMAGETYPE_WEBP => @imagecreatefromwebp($source),
        };

        if (! $image instanceof GdImage) {
            $this->reject($field, 'No se pudo abrir la imagen. Prueba exportándola de nuevo.');
        }

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($source)['Orientation'] ?? 1);
            $image = $this->orient($image, $orientation);
        }

        $name = Str::uuid().'.webp';
        $disk = Storage::disk('cms');

        try {
            foreach (['small' => [720, 77], 'large' => [$maxEdge, 83]] as $size => [$edge, $quality]) {
                $ratio = min(1, $edge / max(imagesx($image), imagesy($image)));
                $width = max(1, (int) round(imagesx($image) * $ratio));
                $height = max(1, (int) round(imagesy($image) * $ratio));
                $resized = imagecreatetruecolor($width, $height);
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

                // Encode to a stream so Flysystem can write outside the web root.
                $buffer = fopen('php://temp', 'w+b');

                try {
                    if (! imagewebp($resized, $buffer, $quality) || ftell($buffer) === 0) {
                        throw new RuntimeException('WebP encoding failed.');
                    }

                    rewind($buffer);
                    $disk->writeStream("$size/$name", $buffer);
                } finally {
                    fclose($buffer);
                    unset($resized);
                }
            }
        } catch (Throwable $error) {
            report($error);
            $this->reject($field, 'No se pudo guardar la imagen. Reintenta o revisa el espacio disponible.');
        }

        return $name;
    }

    public function response(Request $request, string $image, string $size, bool $public): BinaryFileResponse
    {
        $disk = Storage::disk('cms');
        $path = "$size/$image.webp";
        abort_unless($disk->exists($path), 404);

        $response = response()->file($disk->path($path), [
            'Content-Type' => 'image/webp',
            'Cache-Control' => $public ? 'public, max-age=300' : 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);

        if ($public) {
            $response->setEtag("$image-$size");
            $response->isNotModified($request);
        }

        return $response;
    }

    private function orient(GdImage $image, int $orientation): GdImage
    {
        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, $orientation === 4 ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
        }

        $angle = match ($orientation) {
            3 => 180,
            5, 8 => 90,
            6, 7 => -90,
            default => 0,
        };

        return $angle === 0 ? $image : (imagerotate($image, $angle, 0) ?: $image);
    }

    private function reject(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
