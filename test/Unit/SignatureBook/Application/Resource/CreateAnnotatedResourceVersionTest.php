<?php

namespace SignatureBook\Application\Resource;

use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Attachment\Domain\AttachmentType;
use MaarchCourrier\Contact\Domain\Contact;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\SignatureBook\Application\Resource\CreateAnnotatedResourceVersion;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotCreateNewResourceVersionProblem;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\CreateVersionServiceMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class CreateAnnotatedResourceVersionTest extends TestCase
{
    private CreateAnnotatedResourceVersion $createAnnotatedResourceVersion;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private AttachmentRepositoryMock $attachmentRepositoryMock;
    private CreateVersionServiceMock $createVersionServiceMock;

    private int $resId = 100;
    private string $encodedContent = '';

    protected function setUp(): void
    {
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();
        $this->createVersionServiceMock = new CreateVersionServiceMock();

        $this->createAnnotatedResourceVersion = new CreateAnnotatedResourceVersion(
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            $this->createVersionServiceMock
        );

        $this->user = new User();
        $this->user->setId(1);

        $document = (new Document())
            ->setFileName('the-file.pdf')
            ->setFileExtension('pdf');

        $this->mainResourceRepositoryMock->mainResource = (new MainResource())
            ->setResId(100)
            ->setSubject('Courrier Test')
            ->setTypist($this->user)
            ->setChrono('MAARCH/2024/1')
            ->setDocument($document);

        $this->attachmentRepositoryMock->attachment = $this->makeAttachment($document);

        $this->encodedContent = 'encodedContent';
    }

    private function makeAttachment(Document $document): Attachment
    {
        $signableAttachmentType = (new AttachmentType())
            ->setType('response_project')
            ->setLabel('Projet de réponse')
            ->setSignable(true);

        return (new Attachment())
            ->setChrono('MAARCH/2024D/1000')
            ->setTitle('PDF_Reponse_blocsignature')
            ->setTypist($this->user)
            ->setRecipient((new Contact())->setId(6))
            ->setRelation(1)
            ->setExternalDocumentId(20)
            ->setType($signableAttachmentType);
    }

    protected function tearDown(): void
    {
        $this->attachmentRepositoryMock->attachmentNotExists = false;
    }

    /**
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     */
    public function testCannotCreateMainResourceVersionIfInitialResourceDoesNotExist(): void
    {
        $this->mainResourceRepositoryMock->mainResource = null;
        $this->expectException(ResourceDoesNotExistProblem::class);
        $this->createAnnotatedResourceVersion->execute(
            $this->resId,
            $this->encodedContent
        );
    }

    /**
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     */
    public function testCannotCreateMainResourceVersionIfEncodedContentIsEmpty(): void
    {
        $this->encodedContent = '';
        $this->expectException(CannotCreateNewResourceVersionProblem::class);
        $this->createAnnotatedResourceVersion->execute(
            $this->resId,
            $this->encodedContent
        );
    }

    /**
     * @return void
     * @throws CannotCreateNewResourceVersionProblem
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanCreateMainResourceVersion(): void
    {
        $newResource = $this->createAnnotatedResourceVersion->execute(
            $this->resId,
            $this->encodedContent
        );

        $this->assertIsObject($newResource);
        $this->assertInstanceOf(MainResourceInterface::class, $newResource);
        $this->assertTrue($this->createVersionServiceMock->mainResourceUpdated);
    }

    /**
     * @return void
     * @throws CannotCreateNewResourceVersionProblem
     * @throws ResourceDoesNotExistProblem
     */
    public function testCannotCreateAttachmentVersionIfInitialAttachmentDoesNotExist(): void
    {
        $this->attachmentRepositoryMock->attachmentNotExists = true;

        $this->expectException(ResourceDoesNotExistProblem::class);
        $this->createAnnotatedResourceVersion->execute(
            $this->resId,
            $this->encodedContent,
            true,
            true
        );
    }

    /**
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     */
    public function testCannotCreateAttachmentVersionIfEncodedContentIsEmpty(): void
    {
        $this->encodedContent = '';
        $this->expectException(CannotCreateNewResourceVersionProblem::class);
        $result = $this->createAnnotatedResourceVersion->execute(
            $this->resId,
            $this->encodedContent,
            true,
            true
        );
    }


    /**
     * @return void
     * @throws CannotCreateNewResourceVersionProblem
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanCreateAttachmentVersion(): void
    {
        $newResource = $this->createAnnotatedResourceVersion->execute(
            $this->resId,
            $this->encodedContent,
            true,
            true
        );

        $this->assertIsObject($newResource);
        $this->assertInstanceOf(AttachmentInterface::class, $newResource);
        $this->assertTrue($this->createVersionServiceMock->attachmentUpdated);
    }
}
