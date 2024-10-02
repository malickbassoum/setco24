<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Document File Path Service
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentStorage\Application;

use MaarchCourrier\Core\Domain\DocumentStorage\Port\HasDocumentFileInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentNotFoundInStorageProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentStorageDoesNotExistProblem;

class DocumentFilePathBuilder
{
    public function __construct(
        private readonly DocServerRepositoryInterface $docServerRepository,
        private readonly FileSystemServiceInterface $fileSystemService
    ) {
    }

    /**
     * @param HasDocumentFileInterface $documentFile
     *
     * @return string
     * @throws DocumentNotFoundInStorageProblem
     * @throws DocumentStorageDoesNotExistProblem
     */
    public function build(HasDocumentFileInterface $documentFile): string
    {
        $docServer = $this->docServerRepository->getById($documentFile->getDocServerId());

        if (empty($docServer) || !$this->fileSystemService->doesFolderExist($docServer->getPathTemplate())) {
            throw new DocumentStorageDoesNotExistProblem();
        }

        $filePath = '';
        if (
            !empty($docServer->getPathTemplate()) &&
            $this->fileSystemService->doesFileExist($docServer->getPathTemplate())
        ) {
            $filePath = $docServer->getPathTemplate() .
                str_replace('#', DIRECTORY_SEPARATOR, $documentFile->getPath()) . $documentFile->getFileName();
        }

        if (!$this->fileSystemService->doesFileExist($filePath)) {
            throw new DocumentNotFoundInStorageProblem();
        }

        return $filePath;
    }
}
