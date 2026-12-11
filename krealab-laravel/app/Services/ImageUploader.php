<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Guarda imágenes del portafolio de forma segura:
 *  - comprueba el contenido real del archivo (no la extensión),
 *  - rechaza imágenes gigantes (bombas de descompresión),
 *  - RE-CODIFICA la imagen con GD: cualquier código o metadato escondido
 *    (EXIF, GPS, payloads PHP) desaparece,
 *  - usa un nombre aleatorio y la guarda en public/uploads/projects.
 */
class ImageUploader
{
    private const DIR = 'uploads/projects';

    /** Carpetas permitidas dentro de /public. */
    private const DIRS = ['uploads/projects', 'uploads/blog', 'uploads/clients'];

    public function store(UploadedFile $file, string $dir = self::DIR): string
    {
        if (! in_array($dir, self::DIRS, true)) {
            throw new \InvalidArgumentException('Carpeta de subida no permitida.');
        }

        $info = @getimagesize($file->getRealPath());
        if ($info === false) {
            $this->fail('El archivo no es una imagen válida.');
        }

        [$width, $height, $type] = $info;
        $allowed = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];
        if (! in_array($type, $allowed, true)) {
            $this->fail('Solo se permiten imágenes JPG, PNG o WebP.');
        }

        $cfg = config('krealab.images');
        if ($width * $height > $cfg['max_pixels']) {
            $this->fail('La imagen es demasiado grande en píxeles.');
        }

        $src = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG => @imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => @imagecreatefromwebp($file->getRealPath()),
        };
        if (! $src) {
            $this->fail('No se pudo leer la imagen.');
        }

        if ($type === IMAGETYPE_JPEG) {
            $src = $this->fixOrientation($src, $file->getRealPath());
            $width = imagesx($src);
            $height = imagesy($src);
        }

        $scale = min(1, $cfg['max_width'] / $width);
        $newW = (int) round($width * $scale);
        $newH = (int) round($height * $scale);

        $dst = imagecreatetruecolor($newW, $newH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $width, $height);
        imagedestroy($src);

        $folder = $dir;
        $dir = public_path($folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $useWebp = function_exists('imagewebp');
        $name = Str::uuid()->toString().($useWebp ? '.webp' : '.jpg');
        $path = $dir.DIRECTORY_SEPARATOR.$name;

        $ok = $useWebp
            ? imagewebp($dst, $path, $cfg['quality'])
            : imagejpeg($dst, $path, $cfg['quality']);
        imagedestroy($dst);

        if (! $ok) {
            $this->fail('No se pudo guardar la imagen.');
        }
        @chmod($path, 0644);

        return $folder.'/'.$name;
    }

    public function delete(?string $relativePath): void
    {
        $folder = $relativePath ? dirname($relativePath) : null;
        if (! $relativePath || ! in_array($folder, self::DIRS, true)) {
            return; // nunca borrar fuera de las carpetas de subidas
        }

        $full = public_path($relativePath);
        $real = realpath($full);
        $base = realpath(public_path($folder));

        if ($real && $base && str_starts_with($real, $base.DIRECTORY_SEPARATOR) && is_file($real)) {
            @unlink($real);
        }
    }

    /** Las fotos de celular vienen giradas en EXIF; las enderezamos antes de borrar el EXIF. */
    private function fixOrientation(\GdImage $img, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data($path);
        $angle = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle ? (imagerotate($img, $angle, 0) ?: $img) : $img;
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['image' => $message]);
    }
}
