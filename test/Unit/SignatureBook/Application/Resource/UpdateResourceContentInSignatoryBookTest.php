<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   UpdateResourceContentInSignatoryBook test
 * @author  dev@maarch.org
 */

namespace SignatureBook\Application\Resource;

use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Attachment\Domain\AttachmentType;
use MaarchCourrier\Contact\Domain\Contact;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\SignatureBook\Application\Resource\UpdateResourceContentInSignatoryBook;
use MaarchCourrier\SignatureBook\Domain\Problem\CurrentTokenIsNotFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotUpdateResourceContentInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\MaarchParapheurResourceServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class UpdateResourceContentInSignatoryBookTest extends TestCase
{
    private UpdateResourceContentInSignatoryBook $updateResourceContentInSignatoryBook;
    private SignatureServiceJsonConfigLoaderMock $signatureServiceJsonConfigLoaderMock;
    private MaarchParapheurResourceServiceMock $maarchParapheurResourceServiceMock;
    private CurrentUserInformationsMock $currentUserInformationsMock;
    private ?MainResource $mainResource = null;
    private ?Attachment $attachment = null;
    private string $encodedContent = '';
    private User $user;

    protected function setUp(): void
    {
        $this->signatureServiceJsonConfigLoaderMock = new SignatureServiceJsonConfigLoaderMock();
        $this->maarchParapheurResourceServiceMock = new MaarchParapheurResourceServiceMock();
        $this->currentUserInformationsMock = new CurrentUserInformationsMock();

        $this->updateResourceContentInSignatoryBook = new UpdateResourceContentInSignatoryBook(
            $this->signatureServiceJsonConfigLoaderMock,
            $this->maarchParapheurResourceServiceMock,
            $this->currentUserInformationsMock
        );

        $this->mainResource = $this->createMainResource();
        $this->attachment = $this->createAttachment();
    }

    protected function tearDown(): void
    {
        $this->maarchParapheurResourceServiceMock->updateResourceContentIsCalled = false;
        $this->maarchParapheurResourceServiceMock->errorReturnApi = false;
        $this->maarchParapheurResourceServiceMock->errorReturnApiContent = [];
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
            ->setRecipient((new Contact())->setId(6))
            ->setRelation(1)
            ->setExternalDocumentId(20)
            ->setType($signableAttachmentType)
            ->setMainResource($this->mainResource);
    }

    /**
     * @return void
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotUpdateContentIfConfigNotFound(): void
    {
        $this->signatureServiceJsonConfigLoaderMock->signatureServiceConfigLoader = null;
        $this->expectException(SignatureBookNoConfigFoundProblem::class);
        $this->updateResourceContentInSignatoryBook->execute($this->mainResource, $this->encodedContent);
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     */
    public function testCanUpdateResourceInSignatoryBook(): void
    {
        $this->updateResourceContentInSignatoryBook->execute($this->mainResource, $this->encodedContent);
        $this->assertTrue($this->maarchParapheurResourceServiceMock->updateResourceContentIsCalled);
    }

    /**
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     */
    public function testCanUpdateAttachmentInSignatoryBook(): void
    {
        $this->updateResourceContentInSignatoryBook->execute($this->attachment, $this->encodedContent);
        $this->assertTrue($this->maarchParapheurResourceServiceMock->updateResourceContentIsCalled);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     */
    public function testCannotUpdateResourceIfSignatoryBookReturnsError(): void
    {
        $this->maarchParapheurResourceServiceMock->errorReturnApi = true;
        $this->maarchParapheurResourceServiceMock->errorReturnApiContent = ['error' => 'API Error'];
        $this->expectException(CannotUpdateResourceContentInSignatoryBookProblem::class);
        $this->updateResourceContentInSignatoryBook->execute($this->mainResource, $this->encodedContent);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     */
    public function testCannotUpdateResourceIfTokenIsEmpty(): void
    {
        $this->currentUserInformationsMock->token = '';
        $this->expectException(CurrentTokenIsNotFoundProblem::class);
        $this->updateResourceContentInSignatoryBook->execute($this->mainResource, $this->encodedContent);
    }
}
