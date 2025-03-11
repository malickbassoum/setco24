<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief File System Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentStorage\Infrastructure\Service;

use finfo;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;

class FileSystemService implements FileSystemServiceInterface
{
    public function getFileMimeTypeByContent(string $fileContent): false|string
    {
        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        return $fileInfo->buffer($fileContent);
    }

    public function doesFolderExist(string $folderPath): bool
    {
        if (empty($folderPath)) {
            return false;
        }
        return is_dir($folderPath);
    }

    public function doesFileExist(string $filePath): bool
    {
        if (empty($filePath)) {
            return false;
        }
        return file_exists($filePath);
    }

    /**
     * @return false|string The function returns the read data or false on failure.
     */
    public function getFileContent(string $filePath): false|string
    {
        return file_get_contents($filePath);
    }

    public function getFingerPrint(string $filePath, string $mode = ''): string
    {
        if (empty($mode) || $mode == 'NONE') {
            $mode = 'sha512';
        }

        return hash_file(strtolower($mode), $filePath);
    }
}
