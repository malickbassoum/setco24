<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Attachment File Retriever Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\Attachment\Application;

use DateTimeImmutable;
use MaarchCourrier\Attachment\Application\AttachmentFileRetriever;
use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Attachment\Domain\AttachmentType;
use MaarchCourrier\Core\Domain\Attachment\AttachmentNotFoundProblem;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\DocumentStorage\Application\FilePathBuilder;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\DocServerTypeRepositoryInterface;
use MaarchCourrier\DocumentStorage\Domain\Port\FileSystemServiceInterface;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\MainResource\Domain\Integration;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentConversion\Mock\ConvertPdfServiceMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\DocServerRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\DocServerTypeRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class AttachmentFileRetrieverTest extends TestCase
{
    public AttachmentRepositoryInterface $attachmentRepository;
    public ConvertPdfServiceMock $convertPdfService;
    public DocServerRepositoryInterface $docServerRepository;
    public DocServerTypeRepositoryInterface $docServerTypeRepository;
    public FileSystemServiceInterface $fileSystemService;
    public FilePathBuilder $filePathBuilder;
    public AttachmentFileRetriever $attachmentFileRetriever;

    protected function setUp(): void
    {
        $user = (new User())
            ->setId(1);
        $document = (new Document())
            ->setDocserverId('docserver-id')
            ->setFileName('the-file.pdf')
            ->setPath('file-path/')
            ->setFileExtension('pdf')
            ->setFingerprint('123azertyuiop');
        $integration = (new Integration())->setInSignatureBook(false);

        $this->attachmentRepository = new AttachmentRepositoryMock();
        $this->attachmentRepository->attachment = (new Attachment())
            ->setResId(1)
            ->setTitle('Demande de document')
            ->setChrono('MAARCH/2024/1')
            ->setStatus('A_TRA')
            ->setMainResource(
                (new MainResource())
                    ->setResId(100)
                    ->setSubject('Courrier Test')
                    ->setTypist($user)
                    ->setChrono('MAARCH/2024/100')
                    ->setDocument($document)
                    ->setIntegration($integration)
                    ->setCreationDate(new DateTimeImmutable())
                    ->setModificationDate(new DateTimeImmutable())
            )
            ->setTypist($user)
            ->setRelation(1)
            ->setType(
                (new AttachmentType())
                    ->setType('response_project')
                    ->setLabel('Projet de réponse')
                    ->setSignable(true)
            )
            ->setDocument($document)
            ->setCreationDate(new DateTimeImmutable())
            ->setModificationDate(new DateTimeImmutable());

        $this->convertPdfService = new ConvertPdfServiceMock();
        $this->docServerTypeRepository = new DocServerTypeRepositoryMock();
        $this->docServerRepository = new DocServerRepositoryMock($this->docServerTypeRepository);
        $this->fileSystemService = new FileSystemServiceMock();
        $this->filePathBuilder = new FilePathBuilder(
            $this->docServerRepository,
            $this->fileSystemService
        );
        $this->attachmentFileRetriever = new AttachmentFileRetriever(
            $this->attachmentRepository,
            $this->convertPdfService,
            $this->filePathBuilder
        );
    }

    /**
     * @throws FileNotFoundInDocServerProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws AttachmentNotFoundProblem
     */
    public function testCannotRetrieveAttachmentFileWithoutAnAttachmentInTheDatabase(): void
    {
        $this->attachmentRepository->attachmentNotExists = true;
        $this->expectExceptionObject(new AttachmentNotFoundProblem(1));
        $this->attachmentFileRetriever->getById(1);
    }

    /**
     * @throws FileNotFoundInDocServerProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws AttachmentNotFoundProblem
     */
    public function testRetrieveOriginalAttachmentFile(): void
    {
        $expectedFilename = ($this->attachmentRepository->attachment->getTitle() ?? 'document') . '.pdf';
        $this->fileSystemService->fingerPrint = '123azertyuiop';

        $fileInfo = $this->attachmentFileRetriever->getById(1);

        $this->assertIsArray($fileInfo);
        $this->assertNotEmpty($fileInfo);
        $this->assertEquals($expectedFilename, $fileInfo['filename']);
        $this->assertEquals('DOCSERVER_FOLDER_PATH/file-path/the-file.pdf', $fileInfo['path']);
    }

    /**
     * @throws FileNotFoundInDocServerProblem
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws AttachmentNotFoundProblem
     */
    public function testRetrieveTheSignAttachmentFile(): void
    {
        $expectedFilename = ($this->attachmentRepository->attachment->getTitle() ?? 'document') . '.pdf';
        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentRepository->attachment->setStatus('SIGN');

        $fileInfo = $this->attachmentFileRetriever->getById(1, false);

        $this->assertIsArray($fileInfo);
        $this->assertNotEmpty($fileInfo);
        $this->assertEquals($expectedFilename, $fileInfo['filename']);
        $this->assertEquals(
            'DOCSERVER_FOLDER_PATH/DOCSERVER_PATH_OF_CONVERTED_DOCS/CONVERTED_FILE_NAME',
            $fileInfo['path']
        );
    }
}
