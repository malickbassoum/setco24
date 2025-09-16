<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief File System Service Mock
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentStorage\Mock;

use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;

class FileSystemServiceMock implements FileSystemServiceInterface
{
    public bool $doesFileMimeTypeExist = true;
    public string $fileMimeType = 'application/pdf';
    public bool $doesFolderExist = true;
    public bool $doesFileExist = true;
    public bool $isFileContentSuccessful = true;
    public bool $isPutFileContentSuccessful = true;
    public string $fingerPrint = '';
    public bool $isValidPdfFile = true;
    public int $numberOfPagesFromPdfFile = 1;


    public function getFileMimeTypeByContent(string $fileContent): false|string
    {
        return $this->doesFileMimeTypeExist ? $this->fileMimeType : false;
    }

    public function doesFolderExist(string $folderPath): bool
    {
        return $this->doesFolderExist;
    }

    public function doesFileExist(string $filePath): bool
    {
        return $this->doesFileExist;
    }

    public function getFileContent(string $filePath): false|string
    {
        if ($this->isFileContentSuccessful) {
            return "something in a file";
        }
        return false;
    }

    public function putFileContent(string $filePath, string $fileContent): false|int
    {
        if ($this->isPutFileContentSuccessful) {
            return count($fileContent);
        }
        return false;
    }

    public function getFingerPrint(string $filePath, string $mode = ''): string
    {
        return $this->fingerPrint;
    }

    public function getNumberOfPagesFromPdfFile(string $filePath): int
    {
        return $this->isValidPdfFile ? $this->numberOfPagesFromPdfFile : 0;
    }
}
