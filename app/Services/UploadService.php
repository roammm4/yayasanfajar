<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;

class UploadService
{
    /**
     * @param array<int, string> $allowedMime
     */
    public function upload(?UploadedFile $file, string $folder, array $allowedMime, int $maxSizeKB = 2048): ?string
    {
        if ($file === null) {
            return null;
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        if ($file->getSizeByUnit('kb') > $maxSizeKB) {
            return null;
        }

        $mime = (string) $file->getMimeType();
        if (! in_array($mime, $allowedMime, true)) {
            return null;
        }

        $newName = $file->getRandomName();
        $targetDir = FCPATH . 'uploads/' . trim($folder, '/');
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $file->move($targetDir, $newName);

        return 'uploads/' . trim($folder, '/') . '/' . $newName;
    }
}
