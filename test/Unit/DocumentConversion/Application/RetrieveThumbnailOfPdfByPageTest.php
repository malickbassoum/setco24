<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Retrieve Thumbnail Of Content By Page Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentConversion\Application;

use MaarchCourrier\Core\Domain\Problem\FileTypeIsNotAllowedProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\Core\Domain\Problem\ParameterStringCanNotBeEmptyProblem;
use MaarchCourrier\DocumentConversion\Application\RetrieveThumbnailOfPdfByPage;
use MaarchCourrier\DocumentConversion\Domain\ConvertedFileInfo;
use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertOnePageFromFileContentProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\CouldNotGetMimeTypeFromFileContentProblem;
use MaarchCourrier\Tests\Unit\DocumentConversion\Mock\ConvertThumbnailServiceMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Spy\DocumentStoragePrivilegeCheckerSpy;
use PHPUnit\Framework\TestCase;

class RetrieveThumbnailOfPdfByPageTest extends TestCase
{
    public FileSystemServiceMock $fileSystemService;
    public DocumentStoragePrivilegeCheckerSpy $documentStoragePrivilegeChecker;
    public ConvertThumbnailServiceMock $convertThumbnailService;
    public RetrieveThumbnailOfPdfByPage $retrieveThumbnailOfPdfByPage;

    protected function setUp(): void
    {
        $this->fileSystemService = new FileSystemServiceMock();
        $this->documentStoragePrivilegeChecker = new DocumentStoragePrivilegeCheckerSpy();
        $this->convertThumbnailService = new ConvertThumbnailServiceMock();

        $this->retrieveThumbnailOfPdfByPage = new RetrieveThumbnailOfPdfByPage(
            $this->fileSystemService,
            $this->documentStoragePrivilegeChecker,
            $this->convertThumbnailService
        );
    }

    public function testCannotGetThumbnailWhenPdfBase64IsEmptyExpectProblem(): void
    {
        $this->expectExceptionObject(new ParameterStringCanNotBeEmptyProblem('base64FileContent'));
        $this->retrieveThumbnailOfPdfByPage->execute('', 1);
    }

    public function testCannotGetThumbnailIfParameterPageIsUnderZeroExpectProblem(): void
    {
        $this->expectExceptionObject(new ParameterMustBeGreaterThanZeroException('page'));
        $this->retrieveThumbnailOfPdfByPage->execute('content', 0);
    }

    public function testCannotGetThumbnailWhenAnErrorOccurredByGettingFileMimeTypeExpectProblem(): void
    {
        $this->fileSystemService->doesFileMimeTypeExist = false;
        $this->expectExceptionObject(new CouldNotGetMimeTypeFromFileContentProblem());
        $this->retrieveThumbnailOfPdfByPage->execute('content', 1);
    }

    public function testCannotGetThumbnailIfFileTypeIsNotAllowedExpectProblem(): void
    {
        $this->fileSystemService->fileMimeType = 'application/test';
        $this->documentStoragePrivilegeChecker->isFileAllowed = false;
        $this->expectExceptionObject(new FileTypeIsNotAllowedProblem('application/test'));
        $this->retrieveThumbnailOfPdfByPage->execute('content', 1);
    }

    public function testCannotGetThumbnailIfFileContentIsNotPdfExpectProblem(): void
    {
        $this->fileSystemService->fileMimeType = 'application/test';
        $this->expectExceptionObject(new FileTypeIsNotAllowedProblem('application/test'));
        $this->retrieveThumbnailOfPdfByPage->execute('content', 1);
    }

    public function testCannotGetThumbnailWhenConversionFailedExpectProblem(): void
    {
        $this->convertThumbnailService->isConvertOnePageFromFileContentSuccessful = false;
        $this->expectExceptionObject(new ConvertOnePageFromFileContentProblem('pdf', 'png', 'Error from test'));
        $this->retrieveThumbnailOfPdfByPage->execute('content', 1);
    }

    public function testSuccessfullyConvertedPdfDocumentToThumbnail(): void
    {
        $result = $this->retrieveThumbnailOfPdfByPage->execute('content', 1);
        $this->assertInstanceOf(ConvertedFileInfo::class, $result);
    }
}
