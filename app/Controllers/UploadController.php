<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class UploadController extends Controller
{
    private const FOLDERS = [
        'projects',
        'software',
        'profile',
        'experience',
        'resume',
    ];

    public function serve(string $folder, string $file)
    {
        $folder = str_replace(['\\', "\0"], '', $folder);
        $file   = str_replace(['\\', "\0"], '', $file);

        $root = realpath(WRITEPATH . 'uploads');
        $path = WRITEPATH . 'uploads/' . $folder . '/' . $file;
        $real = realpath($path);

        $allowed = false;
        foreach (self::FOLDERS as $allowedFolder) {
            if ($folder === $allowedFolder || str_starts_with($folder, $allowedFolder . '/')) {
                $allowed = true;
                break;
            }
        }

        if (! $allowed || $root === false || $real === false || ! str_starts_with($real, $root) || ! is_file($real)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($real) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody(file_get_contents($real));
    }
}
