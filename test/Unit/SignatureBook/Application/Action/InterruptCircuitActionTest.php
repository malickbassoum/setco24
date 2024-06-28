<?php

namespace MaarchCourrier\Tests\Unit\SignatureBook\Application\Action;

use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\Problem\MainResourceDoesNotExistProblem;
use MaarchCourrier\SignatureBook\Application\Action\InterruptCircuitAction;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class InterruptCircuitActionTest extends TestCase
{
    private InterruptCircuitAction $interruptCircuitAction;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private AttachmentRepositoryMock $attachmentRepositoryMock;

    protected function setUp(): void
    {
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();

        $this->interruptCircuitAction = new InterruptCircuitAction(
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            true
        );

        $user = new User();
        $user->setId(1);

        $document = (new Document())
            ->setFileName('the-file.pdf')
            ->setFileExtension('pdf');

        $this->mainResourceRepositoryMock->mainResource = (new MainResource())
            ->setResId(100)
            ->setTypist($user)
            ->setDocument($document);

        $this->attachmentRepositoryMock->attachment = (new Attachment())
            ->setResId(1)
            ->setMainResource($this->mainResourceRepositoryMock->mainResource)
            ->setStatus('FRZ')

            ->setDocument($document);


    }

    public function testNewParapheurIsEnabled(): void
    {
        $result = $this->interruptCircuitAction->unfreezeAttachments(
            $this->attachmentRepositoryMock->attachment->getResId()
        );
        $this->assertTrue($result);
    }

    public function testCanUnfreezeAttachment(): void
    {
        $this->attachmentRepositoryMock->attachmentsInSignatureBook[] = $this->attachmentRepositoryMock->attachment;

        $result = $this->interruptCircuitAction->unfreezeAttachments(
            $this->attachmentRepositoryMock->attachment->getResId()
        );
        $this->assertSame('TRA', $this->attachmentRepositoryMock->attachment->getStatus());
    }

    public function testCanExecuteActionIfAttachmentsListIsEmpty(): void
    {
        $this->attachmentRepositoryMock->attachmentsInSignatureBook = [];

        $result = $this->interruptCircuitAction->unfreezeAttachments(
            $this->attachmentRepositoryMock->attachment->getResId()
        );
        $this->assertTrue($result);
    }

    public function testCannotExecuteActionIfMainResourceDoesNotExist(): void
    {
        $this->mainResourceRepositoryMock->mainResource = null;

        $this->expectException(MainResourceDoesNotExistProblem::class);
        $this->interruptCircuitAction->unfreezeAttachments(
            $this->attachmentRepositoryMock->attachment->getResId()
        );
    }
}
