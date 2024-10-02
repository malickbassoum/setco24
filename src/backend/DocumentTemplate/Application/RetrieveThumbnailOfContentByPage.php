<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Thumbnail Of Content By Page
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Application;

use MaarchCourrier\Core\Domain\DocumentStorage\Port\DocumentStoragePrivilegeCheckerInterface;
use MaarchCourrier\DocumentConversion\Domain\Port\ConvertPdfServiceInterface;
use MaarchCourrier\DocumentConversion\Domain\Port\ConvertThumbnailServiceInterface;
use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertFromEncodedContentProblem;
use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertOnePageFromFileContentProblem;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\DocumentStorage\Domain\Problem\CouldNotGetMimeTypeFromFileContentProblem;
use MaarchCourrier\DocumentTemplate\Domain\Port\MimeTypeServiceInterface;
use MaarchCourrier\DocumentTemplate\Domain\Problem\TemplateFileTypeIsNotAllowedProblem;
use MaarchCourrier\DocumentTemplate\Domain\TemplateFileInfo;

class RetrieveThumbnailOfContentByPage
{
    public function __construct(
        private readonly FileSystemServiceInterface $fileSystemService,
        private readonly DocumentStoragePrivilegeCheckerInterface $documentStoragePrivilegeChecker,
        private readonly MimeTypeServiceInterface $mimeTypeService,
        private readonly ConvertPdfServiceInterface $convertPdfService,
        private readonly ConvertThumbnailServiceInterface $convertThumbnailService
    ) {
    }

    /**
     * @param string $base64FileContent
     * @param string $fileFormat
     * @param int $page
     *
     * @return TemplateFileInfo
     * @throws ConvertFromEncodedContentProblem
     * @throws ConvertOnePageFromFileContentProblem
     * @throws CouldNotGetMimeTypeFromFileContentProblem
     * @throws TemplateFileTypeIsNotAllowedProblem
     */
    public function execute(string $base64FileContent, string $fileFormat, int $page): TemplateFileInfo
    {
        $fileContent = base64_decode($base64FileContent);
        $mimeType = $this->fileSystemService->getFileMimeTypeByContent($fileContent);

        if (empty($mimeType)) {
            throw new CouldNotGetMimeTypeFromFileContentProblem();
        }
        if (
            !$this->documentStoragePrivilegeChecker->isFileAllowed($fileFormat, $mimeType) ||
            !$this->mimeTypeService->isAuthorizedMimeType($mimeType)
        ) {
            throw new TemplateFileTypeIsNotAllowedProblem($mimeType);
        }

        // convert content to pdf
        $result = $this->convertPdfService->convertFromEncodedContent($base64FileContent, strtolower($fileFormat));
        if (!empty($result['errors'])) {
            throw new ConvertFromEncodedContentProblem($result['errors']);
        }
        $fileContent = base64_decode($result['encodedResource']);

        // convert pdf to img
        $result = $this->convertThumbnailService->convertOnePageFromFileContent(
            $fileContent,
            strtolower($fileFormat),
            $page
        );
        if (!empty($result['errors'])) {
            throw new ConvertOnePageFromFileContentProblem('pdf', 'png', $result['errors']);
        }

        $fileContent = base64_encode($result['fileContent']);

        return (new TemplateFileInfo())
            ->setFileContent($fileContent)
            ->setPageCount($result['pageCount'])
            ->setFormat('PNG');
    }
}
