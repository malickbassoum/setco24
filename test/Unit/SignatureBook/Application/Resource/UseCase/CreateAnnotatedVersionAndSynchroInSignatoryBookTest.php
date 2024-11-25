<?php

namespace SignatureBook\Application\Resource\UseCase;
use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Attachment\Domain\AttachmentType;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\SignatureBook\Application\Resource\CreateAnnotatedResourceVersion;
use MaarchCourrier\SignatureBook\Application\Resource\UpdateResourceContentInSignatoryBook;
use MaarchCourrier\SignatureBook\Application\Resource\UseCase\CreateAnnotatedVersionAndSynchroInSignatoryBook;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\CreateVersionServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\MaarchParapheurResourceServiceMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class CreateAnnotatedVersionAndSynchroInSignatoryBookTest extends TestCase
{
    private CreateAnnotatedVersionAndSynchroInSignatoryBook $createAnnotatedVersionAndSynchroInSignatoryBook;
    private MaarchParapheurResourceServiceMock $maarchParapheurResourceServiceMock;
    private SignatureServiceJsonConfigLoaderMock $signatureServiceJsonConfigLoaderMock;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private AttachmentRepositoryMock $attachmentRepositoryMock;
    private CurrentUserInformationsMock $currentUserInformationsMock;
    private string $encodedContent = '';

    protected function setUp(): void
    {

        $this->signatureServiceJsonConfigLoaderMock = new SignatureServiceJsonConfigLoaderMock();
        $this->maarchParapheurResourceServiceMock = new MaarchParapheurResourceServiceMock();
        $this->currentUserInformationsMock = new CurrentUserInformationsMock();

        $updateResourceContentInSignatoryBook = new UpdateResourceContentInSignatoryBook(
            $this->signatureServiceJsonConfigLoaderMock,
            $this->maarchParapheurResourceServiceMock,
            $this->currentUserInformationsMock
        );

        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();
        $this->createVersionServiceMock = new CreateVersionServiceMock();

        $createVersionServiceMock = new CreateAnnotatedResourceVersion(
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            $this->createVersionServiceMock
        );

        $this->createAnnotatedVersionAndSynchroInSignatoryBook = new CreateAnnotatedVersionAndSynchroInSignatoryBook(
            $createVersionServiceMock,
            $updateResourceContentInSignatoryBook
        );

        $this->mainResourceRepositoryMock->mainResource = $this->createMainResource();
        $this->attachmentRepositoryMock->attachment = $this->createAttachment();

        $this->encodedContent = 'encodedContent';

        $this->connectAsUser('ppetit');
    }

    private function createMainResource(): MainResource
    {
        $this->user = new User();
        $this->user->setId(1);

        $document = (new Document())
            ->setFileName('the-file.pdf')
            ->setFileExtension('pdf');

        return (new MainResource())
            ->setResId(100)
            ->setSubject('Courrier Test')
            ->setTypist($this->user)
            ->setChrono('MAARCH/2024/1')
            ->setDocument($document);
    }

    private function createAttachment(): Attachment
    {
        $signableAttachmentType = (new AttachmentType())
            ->setType('response_project')
            ->setLabel('Projet de réponse')
            ->setSignable(true);

        return (new Attachment())
            ->setChrono('MAARCH/2024D/1000')
            ->setTitle('PDF_Reponse_blocsignature')
            ->setTypist($this->user)
            ->setRecipientId(6)
            ->setRecipientType('contact')
            ->setRelation(1)
            ->setExternalDocumentId(20)
            ->setType($signableAttachmentType)
            ->setMainResource($this->mainResourceRepositoryMock->mainResource);
    }

    protected function tearDown(): void
    {

    }

    public function testCanCreateVersionOnlyIfResourceIsNotSynchronizable(): void
    {
        $this->mainResourceRepositoryMock->mainResource->setExternalDocumentId(null);
        $this->createAnnotatedVersionAndSynchroInSignatoryBook->execute(
            100,
            $this->encodedContent
        );

        $this->assertFalse($this->maarchParapheurResourceServiceMock->updateResourceContentIsCalled);
        $this->assertTrue($this->createVersionServiceMock->mainResourceUpdated);
    }

    public function testCanCreateVersionOnlyIfAttachmentIsNotSynchronizable(): void
    {
        $this->attachmentRepositoryMock->attachment->setExternalDocumentId(null);
        $this->createAnnotatedVersionAndSynchroInSignatoryBook->execute(
            100,
            $this->encodedContent,
            true
        );

        $this->assertFalse($this->maarchParapheurResourceServiceMock->updateResourceContentIsCalled);
        $this->assertTrue($this->createVersionServiceMock->attachmentUpdated);
    }

    public function testCanCreateVersionAndSynchronizeMainResource(): void
    {
        $this->mainResourceRepositoryMock->mainResource->setExternalDocumentId(1);
        $this->createAnnotatedVersionAndSynchroInSignatoryBook->execute(
            100,
            $this->encodedContent,
            false
        );

        $this->assertTrue($this->maarchParapheurResourceServiceMock->updateResourceContentIsCalled);
        $this->assertTrue($this->createVersionServiceMock->mainResourceUpdated);
    }

    public function testCanCreateVersionAndSynchronizeAttachment(): void
    {
        $this->attachmentRepositoryMock->attachment->setExternalDocumentId(1);
        $this->createAnnotatedVersionAndSynchroInSignatoryBook->execute(
            100,
            $this->encodedContent,
            true
        );

        $this->assertTrue($this->maarchParapheurResourceServiceMock->updateResourceContentIsCalled);
        $this->assertTrue($this->createVersionServiceMock->attachmentUpdated);
    }
}
