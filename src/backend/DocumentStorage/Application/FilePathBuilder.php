<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief File Path Builder
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentStorage\Application;

use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerTypeRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerTypeDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;

class FilePathBuilder
{
    public function __construct(
        private readonly DocServerRepositoryInterface $docServerRepository,
        private readonly DocServerTypeRepositoryInterface $docServerTypeRepository,
        private readonly FileSystemServiceInterface $fileSystemService
    ) {
    }

    /**
     * @param Document $document
     *
     * @return string
     * @throws DocServerDoesNotExistProblem
     * @throws DocServerTypeDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     */
    public function build(Document $document): string
    {
        $docServer = $this->docServerRepository->getByStorageZoneId($document->getDocserverId());
        if ($docServer == null || !$this->fileSystemService->doesFolderExist($docServer->getPathTemplate())) {
            throw new DocServerDoesNotExistProblem($document->getDocserverId());
        }

        $filePath = $docServer->getPathTemplate() .
            str_replace('#', DIRECTORY_SEPARATOR, $document->getPath()) . $document->getFileName();

        if (!$this->fileSystemService->doesFileExist($filePath)) {
            throw new FileNotFoundInDocServerProblem();
        }

        $docServerType = $this->docServerTypeRepository->getById($docServer->getDocserverTypeId());
        if ($docServerType == null) {
            throw new DocServerTypeDoesNotExistProblem($docServer->getDocserverTypeId());
        }

        if (
            $document->getFingerprint() !=
            $this->fileSystemService->getFingerPrint($filePath, $docServerType->getFingerprintMode())
        ) {
            throw new DocumentFingerPrintDoesNotMatchInDocServerProblem();
        }

        return $filePath;
    }
}
