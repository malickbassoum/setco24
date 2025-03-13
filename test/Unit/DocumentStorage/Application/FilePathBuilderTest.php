<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief File Path Builder Test
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\DocumentStorage\Application;

use MaarchCourrier\DocumentStorage\Application\FilePathBuilder;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\DocServerRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\DocServerTypeRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use PHPUnit\Framework\TestCase;

class FilePathBuilderTest extends TestCase
{
    private DocServerRepositoryMock $docServerRepositoryMock;
    private FileSystemServiceMock $fileSystemServiceMock;
    private FilePathBuilder $filePathBuilder;
    private Document $document;

    protected function setUp(): void
    {
        $docServerTypeRepositoryMock = new DocServerTypeRepositoryMock();
        $this->docServerRepositoryMock = new DocServerRepositoryMock($docServerTypeRepositoryMock);
        $this->fileSystemServiceMock = new FileSystemServiceMock();
        $this->filePathBuilder = new FilePathBuilder(
            $this->docServerRepositoryMock,
            $docServerTypeRepositoryMock,
            $this->fileSystemServiceMock
        );

        $this->document = (new Document())
            ->setFileName('test-document.pdf')
            ->setFileExtension('pdf')
            ->setFingerprint('my-fingerprint')
            ->setPath('file-path/')
            ->setDocServerId('docserver-id');
    }

    /**
     * @return void
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     */
    public function testCannotBuildFilePathWithoutDocserverExistence(): void
    {
        $this->docServerRepositoryMock->isDocServerFound = false;
        $this->expectExceptionObject(new DocServerDoesNotExistProblem($this->document->getDocserverId()));
        $this->filePathBuilder->build($this->document);
    }

    /**
     * @return void
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     */
    public function testCannotBuildFilePathWithoutDocserverFolderExistence(): void
    {
        $this->fileSystemServiceMock->doesFolderExist = false;
        $this->expectExceptionObject(new DocServerDoesNotExistProblem($this->document->getDocserverId()));
        $this->filePathBuilder->build($this->document);
    }

    /**
     * @return void
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     */
    public function testCannotBuildFilePathWithoutFileExistenceInDocserver(): void
    {
        $this->fileSystemServiceMock->doesFileExist = false;
        $this->expectExceptionObject(new FileNotFoundInDocServerProblem());
        $this->filePathBuilder->build($this->document);
    }

    /**
     * @return void
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     */
    public function testCannotBuildFilePathWhenDocumentFingerprintDoesNotMatchInDocServer(): void
    {
        $this->fileSystemServiceMock->fingerPrint = 'another-fingerprint';
        $this->expectExceptionObject(new DocumentFingerPrintDoesNotMatchInDocServerProblem());
        $this->filePathBuilder->build($this->document);
    }

    /**
     * @return void
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     */
    public function testBuildFilePath(): void
    {
        $this->fileSystemServiceMock->fingerPrint = $this->document->getFingerprint();

        $filePath = $this->filePathBuilder->build($this->document);
        $this->assertIsString($filePath);
        $this->assertNotEmpty($filePath);
        $this->assertEquals('DOCSERVER_FOLDER_PATH/file-path/test-document.pdf', $filePath);
    }
}
