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

    public function serve(string ...$segments)
    {
        if (empty($segments)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $segments = array_map(static fn ($s) => str_replace(['\\', "\0", '..'], '', $s), $segments);
        $topFolder = $segments[0] ?? '';

        if (! in_array($topFolder, self::FOLDERS, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $root = realpath(WRITEPATH . 'uploads');
        $relativePath = implode(DIRECTORY_SEPARATOR, $segments);
        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $relativePath;
        $real = realpath($path);

        if ($root === false || $real === false || ! str_starts_with($real, $root) || ! is_file($real)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($real) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody(file_get_contents($real));
    }
}
