<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class UploadService
{
    private const ALLOWED_IMAGES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        'image/gif'  => 'gif',
    ];

    public function storeImage(
        UploadedFile $file,
        string $folder,
        int $maxBytes = 1_048_576,
        bool $squarePreferred = false,
        ?int $maxEdge = 2048,
    ): string {
        $this->assertValid($file, $maxBytes, array_keys(self::ALLOWED_IMAGES));

        $mime = $file->getMimeType();
        $ext  = self::ALLOWED_IMAGES[$mime] ?? $file->getClientExtension();
        $name = $this->uniqueName($ext);
        $dir  = WRITEPATH . 'uploads/' . trim($folder, '/') . '/';

        if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
            throw new \RuntimeException('Upload directory could not be created.');
        }

        if (! $file->move($dir, $name)) {
            throw new \RuntimeException('File could not be saved.');
        }

        $path = $dir . $name;

        if ($squarePreferred && $mime !== 'image/svg+xml') {
            $this->containSquare($path, $maxEdge ?? 512);
        }

        return $name;
    }

    public function storePdf(UploadedFile $file, string $folder, int $maxBytes = 5_242_880): string
    {
        $this->assertValid($file, $maxBytes, ['application/pdf']);

        $name = $this->uniqueName('pdf');
        $dir  = WRITEPATH . 'uploads/' . trim($folder, '/') . '/';

        if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
            throw new \RuntimeException('Upload directory could not be created.');
        }

        if (! $file->move($dir, $name)) {
            throw new \RuntimeException('File could not be saved.');
        }

        return $name;
    }

    public function delete(?string $filename, string $folder): void
    {
        if ($filename === null || $filename === '') {
            return;
        }

        $path = WRITEPATH . 'uploads/' . trim($folder, '/') . '/' . basename($filename);
        if (is_file($path)) {
            unlink($path);
        }
    }

    private function assertValid(UploadedFile $file, int $maxBytes, array $mimes): void
    {
        if (! $file->isValid()) {
            throw new \InvalidArgumentException($file->getErrorString());
        }

        if ($file->getSize() > $maxBytes) {
            throw new \InvalidArgumentException('File exceeds the maximum allowed size.');
        }

        $mime = $file->getMimeType();
        if (! in_array($mime, $mimes, true)) {
            throw new \InvalidArgumentException('File type is not allowed.');
        }
    }

    private function uniqueName(string $ext): string
    {
        $ext = strtolower(preg_replace('/[^a-z0-9]/i', '', $ext) ?? 'bin');

        return date('YmdHis') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    }

    private function containSquare(string $path, int $maxEdge): void
    {
        $info = @getimagesize($path);
        if ($info === false) {
            return;
        }

        [$width, $height, $type] = $info;
        if ($width < 1 || $height < 1) {
            return;
        }

        $src = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($path) : false,
            default        => false,
        };

        if ($src === false) {
            return;
        }

        $side = min($width, $height, $maxEdge);
        $dst  = imagecreatetruecolor($side, $side);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);

        $srcX = (int) (($width - min($width, $height)) / 2);
        $srcY = (int) (($height - min($width, $height)) / 2);
        $crop = min($width, $height);

        imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $side, $side, $crop, $crop);

        match ($type) {
            IMAGETYPE_JPEG => imagejpeg($dst, $path, 88),
            IMAGETYPE_PNG  => imagepng($dst, $path, 6),
            IMAGETYPE_WEBP => function_exists('imagewebp') ? imagewebp($dst, $path, 86) : imagepng($dst, $path, 6),
            default        => null,
        };

        imagedestroy($src);
        imagedestroy($dst);
    }
}
