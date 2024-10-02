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

namespace MaarchCourrier\Tests\Unit\DocumentTemplate\Application;

use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertFromEncodedContentProblem;
use MaarchCourrier\DocumentConversion\Domain\Problem\ConvertOnePageFromFileContentProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\CouldNotGetMimeTypeFromFileContentProblem;
use MaarchCourrier\DocumentTemplate\Application\RetrieveThumbnailOfContentByPage;
use MaarchCourrier\DocumentTemplate\Domain\Problem\TemplateFileTypeIsNotAllowedProblem;
use MaarchCourrier\Tests\Unit\DocumentConversion\Mock\ConvertPdfServiceMock;
use MaarchCourrier\Tests\Unit\DocumentConversion\Mock\ConvertThumbnailServiceMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Spy\DocumentStoragePrivilegeCheckerSpy;
use MaarchCourrier\Tests\Unit\DocumentTemplate\Spy\MimeTypeServiceSpy;
use PHPUnit\Framework\TestCase;

class RetrieveThumbnailOfContentByPageTest extends TestCase
{
    public FileSystemServiceMock $fileSystemService;
    public DocumentStoragePrivilegeCheckerSpy $documentStoragePrivilegeChecker;
    public MimeTypeServiceSpy $mimeTypeService;
    public ConvertPdfServiceMock $convertPdfService;
    public ConvertThumbnailServiceMock $convertThumbnailService;
    public RetrieveThumbnailOfContentByPage $retrieveThumbnailOfContentByPage;

    protected function setUp(): void
    {
        $this->fileSystemService = new FileSystemServiceMock();
        $this->documentStoragePrivilegeChecker = new DocumentStoragePrivilegeCheckerSpy();
        $this->mimeTypeService = new MimeTypeServiceSpy();
        $this->convertPdfService = new ConvertPdfServiceMock();
        $this->convertThumbnailService = new ConvertThumbnailServiceMock();

        $this->retrieveThumbnailOfContentByPage = new RetrieveThumbnailOfContentByPage(
            $this->fileSystemService,
            $this->documentStoragePrivilegeChecker,
            $this->mimeTypeService,
            $this->convertPdfService,
            $this->convertThumbnailService
        );
    }

    public function testCannotGetMimeTypeFromFileContentExpectProblem(): void
    {
        $this->fileSystemService->doesFileMimeTypeExist = false;
        $this->expectExceptionObject(new CouldNotGetMimeTypeFromFileContentProblem());
        $this->retrieveThumbnailOfContentByPage->execute("", "", 0);
    }

    public function testWhenDocumentStorageFileTypeIsNotAllowedExpectProblem(): void
    {
        $this->documentStoragePrivilegeChecker->isFileAllowed = false;
        $this->expectExceptionObject(new TemplateFileTypeIsNotAllowedProblem(""));
        $this->retrieveThumbnailOfContentByPage->execute("", "", 0);
    }

    public function testWhenTemplateFileTypeIsNotAllowedExpectProblem(): void
    {
        $this->mimeTypeService->isAuthorizedMimeType = false;
        $this->expectExceptionObject(new TemplateFileTypeIsNotAllowedProblem(""));
        $this->retrieveThumbnailOfContentByPage->execute("", "", 0);
    }

    public function testWhenCouldNotConvertFromEncodedContentExpectProblem(): void
    {
        $this->convertPdfService->isConvertEncodedContentSuccessful = false;
        $this->expectExceptionObject(new ConvertFromEncodedContentProblem(""));
        $this->retrieveThumbnailOfContentByPage->execute("", "", 0);
    }

    public function testWhenCouldNotConvertFromPdfToThumbnailPngExpectProblem(): void
    {
        $this->convertThumbnailService->isConvertOnePageFromFileContentSuccessful = false;
        $this->expectExceptionObject(new ConvertOnePageFromFileContentProblem('pdf', 'png', 'Error from test'));
        $this->retrieveThumbnailOfContentByPage->execute("", "", 0);
    }

    public function testSuccessfullyConvertToAnThumbnail(): void
    {
        $result = $this->retrieveThumbnailOfContentByPage->execute("Office file content", "TXT", 1);
        self::assertSame("Y29udmVydGVkIGltYWdlIGZpbGUgY29udGVudA==", $result->getFileContent());
        self::assertSame("PNG", $result->getFormat());
        self::assertSame(1, $result->getPageCount());
    }
}
