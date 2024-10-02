<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Thumbnail Template By Page
 * @author dev@maarch.org
 */

namespace MaarchCourrier\DocumentTemplate\Application;

use MaarchCourrier\DocumentConversion\Domain\Port\ConvertPdfServiceInterface;
use MaarchCourrier\DocumentConversion\Domain\Port\ConvertThumbnailServiceInterface;
use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertFromEncodedContentProblem;
use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertOnePageFromFileContentProblem;
use MaarchCourrier\DocumentStorage\Application\DocumentFilePathBuilder;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\DocumentTemplate\Domain\Port\TemplateRepositoryInterface;
use MaarchCourrier\DocumentTemplate\Domain\Problem\TemplateDoesNotExistProblem;
use MaarchCourrier\DocumentTemplate\Domain\Problem\TemplateHasNoOfficeContentProblem;
use MaarchCourrier\DocumentTemplate\Domain\TemplateFileInfo;

class RetrieveThumbnailTemplateByPage
{
    public function __construct(
        private readonly TemplateRepositoryInterface $templateRepository,
        private readonly DocumentFilePathBuilder $documentFilePathBuilder,
        private readonly FileSystemServiceInterface $fileSystemService,
        private readonly ConvertPdfServiceInterface $convertPdfService,
        private readonly ConvertThumbnailServiceInterface $convertThumbnailService
    ) {
    }

    /**
     * @throws TemplateDoesNotExistProblem
     * @throws TemplateHasNoOfficeContentProblem
     */
    public function execute(int $templateId, int $page): TemplateFileInfo
    {
        $template = $this->templateRepository->getById($templateId);
        if (empty($template)) {
            throw new TemplateDoesNotExistProblem();
        }
        if (empty($template->getPath()) || empty($template->getFileName())) {
            throw new TemplateHasNoOfficeContentProblem($template);
        }

        // get office document path
        $templateOfficeFilePath = $this->documentFilePathBuilder->build($template);
        $fileContent = $this->fileSystemService->getFileContent($templateOfficeFilePath);
        $extension = pathinfo($template->getFileName(), PATHINFO_EXTENSION);

        // convert office document to pdf
        $result = $this->convertPdfService->convertFromEncodedContent(base64_encode($fileContent), $extension);
        if (!empty($result['errors'])) {
            throw new ConvertFromEncodedContentProblem($result['errors']);
        }
        $fileContent = base64_decode($result['encodedResource']);

        // then convert it to img of the page
        $result = $this->convertThumbnailService->convertOnePageFromFileContent($fileContent, $extension, $page);
        if (!empty($result['errors'])) {
            throw new ConvertOnePageFromFileContentProblem('pdf', 'png', $result['errors']);
        }

        $fileContent = base64_encode($result['fileContent']);

        return (new TemplateFileInfo())
            ->setPageCount($result['pageCount'])
            ->setFormat('PNG')
            ->setFileContent($fileContent);
    }
}
