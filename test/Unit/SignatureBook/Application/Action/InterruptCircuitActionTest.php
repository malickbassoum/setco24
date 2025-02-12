<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief   InterruptCircuitActionTest
 * @author  dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Application\Action;

use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Core\Domain\Basket\Problem\BasketNotFoundProblem;
use MaarchCourrier\Core\Domain\Group\Problem\GroupDoesNotExistProblem;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\Problem\MainResourceDoesNotExistProblem;
use MaarchCourrier\SignatureBook\Application\Action\Checker\SignatureBookActionPermissionChecker;
use MaarchCourrier\SignatureBook\Application\Action\InterruptCircuitAction;
use MaarchCourrier\SignatureBook\Application\Resource\CreateAnnotatedResourceVersion;
use MaarchCourrier\SignatureBook\Application\Resource\UpdateResourceContentInSignatoryBook;
use MaarchCourrier\SignatureBook\Application\Resource\UseCase\CreateAnnotatedVersionAndSynchroInSignatoryBook;
use MaarchCourrier\DiffusionList\Domain\ListInstance;
use MaarchCourrier\Core\Domain\DiffusionList\Mode;
use MaarchCourrier\SignatureBook\Domain\Problem\Action\ConnectedUserCannotPerformActionInBasketProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\CurrentTokenIsNotFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\NoDocumentsInSignatureBookForThisId;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotCreateNewResourceVersionProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotUpdateResourceContentInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketClauseServiceMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\RedirectBasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Group\Mock\GroupRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\MaarchParapheurSignatureServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\CreateVersionServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\MaarchParapheurResourceServiceMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Repository\VisaWorkflowRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\UserRepositoryMock;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;

class InterruptCircuitActionTest extends TestCase
{
    private InterruptCircuitAction $interruptCircuitAction;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private AttachmentRepositoryMock $attachmentRepositoryMock;
    private CurrentUserInformationsMock $currentUserRepositoryMock;
    private SignatureServiceJsonConfigLoaderMock $configLoaderMock;
    private MaarchParapheurSignatureServiceMock $signatureServiceMock;
    private CreateVersionServiceMock $createVersionServiceMock;
    private array $data = [];

    protected function setUp(): void
    {
        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();
        $this->currentUserRepositoryMock = new CurrentUserInformationsMock();
        $this->configLoaderMock = new SignatureServiceJsonConfigLoaderMock();
        $this->signatureServiceMock = new MaarchParapheurSignatureServiceMock();
        $this->visaWorkflowRepositoryMock = new VisaWorkflowRepositoryMock();
        $this->createVersionServiceMock = new CreateVersionServiceMock();

        $this->visaWorkflowRepositoryMock->listInstance =
            (new ListInstance())
                ->setResId(1)
                ->setSequence(1)
                ->setItemId(13)
                ->setItemType('user_id')
                ->setItemMode(Mode::SIGN)
                ->setSignatory(true)
                ->setRequestedSignature(true)
                ->setListInstanceId(1);


        $createVersionResource = new CreateAnnotatedResourceVersion(
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            $this->createVersionServiceMock
        );

        $updateResourceInSignatoryBook = new UpdateResourceContentInSignatoryBook(
            $this->configLoaderMock,
            new MaarchParapheurResourceServiceMock(),
            $this->currentUserRepositoryMock
        );

        $this->interruptCircuitAction = new InterruptCircuitAction(
            $this->currentUserRepositoryMock,
            $this->mainResourceRepositoryMock,
            $this->attachmentRepositoryMock,
            $this->signatureServiceMock,
            $this->configLoaderMock,
            new SignatureBookActionPermissionChecker(
                new BasketRepositoryMock(),
                new BasketClauseServiceMock(),
                new GroupRepositoryMock(),
                $this->mainResourceRepositoryMock,
                $this->visaWorkflowRepositoryMock,
                new RedirectBasketRepositoryMock()
            ),
            new CreateAnnotatedVersionAndSynchroInSignatoryBook(
                $createVersionResource,
                $updateResourceInSignatoryBook
            )
        );

        $user = new User();
        $user->setId(13);

        $document = (new Document())
            ->setFileName('the-file.pdf')
            ->setFileExtension('pdf');

        $this->mainResourceRepositoryMock->mainResource = (new MainResource())
            ->setResId(100)
            ->setTypist($user)
            ->setDocument($document)
            ->setExternalDocumentId(10);

        $this->attachmentRepositoryMock->attachment = (new Attachment())
            ->setResId(1)
            ->setMainResource($this->mainResourceRepositoryMock->mainResource)
            ->setStatus('FRZ')
            ->setDocument($document)
            ->setExternalDocumentId(20);


        $this->signatureServiceMock->refuseSignature = false;

        $this->data = [
            "100" => [
                [
                    "resId"                      => 100,
                    "resIdMaster"                => 100,
                    "isAttachment"               => false,
                    "fileContentWithAnnotations" => "encodedContentAnnotation",
                    "isAnnotated"                => true,
                ]
            ]
        ];
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     */
    public function testCannotRefuseIfTheSignatureBookConfigIsNotFound(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->configLoaderMock->signatureServiceConfigLoader = null;
        $this->expectException(SignatureBookNoConfigFoundProblem::class);
        $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotInterruptIfNoTokenIsFound(): void
    {
        $this->currentUserRepositoryMock->token = '';
        $basketOwner = (new User())
            ->setId(13);

        $this->expectException(CurrentTokenIsNotFoundProblem::class);
        $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotExecuteActionIfMainResourceDoesNotExist(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $resId = $this->mainResourceRepositoryMock->mainResource->getResId();
        $this->mainResourceRepositoryMock->mainResource = null;

        $this->expectException(MainResourceDoesNotExistProblem::class);
        $this->interruptCircuitAction->execute(
            $resId,
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotInterruptWhenConnectedUserIsNotTheCurrentUserStepInWorkflow(): void
    {
        $this->currentUserRepositoryMock->userId = 10;
        $basketOwner = (new User())
            ->setId(13);

        $this->expectException(ConnectedUserCannotPerformActionInBasketProblem::class);
        $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotSignInAMonitoringBasketIfTheConnectedUserNotTheCurrentUserStepInWorkflow(): void
    {
        $this->mainResourceRepositoryMock->mainResource->setTypist((new User())->setId(10));
        $this->currentUserRepositoryMock->userId = 13;
        $basketOwner = (new User())
            ->setId(13);
        $this->expectException(ConnectedUserCannotPerformActionInBasketProblem::class);
        $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotExecuteActionIfThereIsNotDocumentInDataForSelectedResId(): void
    {
        $this->data = [];
        $basketOwner = (new User())
            ->setId(13);
        $this->attachmentRepositoryMock->attachmentsInSignatureBook = [];

        $this->expectException(NoDocumentsInSignatureBookForThisId::class);
        $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCanRefuseInParapheurIfExternalIdSetForMainResourceOnly(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->attachmentRepositoryMock->attachmentsInSignatureBook = [];

        $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
        $this->assertTrue($this->signatureServiceMock->refuseSignature);
        $this->assertTrue($this->createVersionServiceMock->mainResourceUpdated);
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCanRefuseInParapheurIfExternalIdSetForAttachmentOnly(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->mainResourceRepositoryMock->mainResource->setExternalDocumentId(null);
        $this->attachmentRepositoryMock->attachmentsInSignatureBook[] = $this->attachmentRepositoryMock->attachment;

        $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
        $this->assertTrue($this->signatureServiceMock->refuseSignature);
        $this->assertTrue($this->createVersionServiceMock->mainResourceUpdated);
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCanUnfreezeAttachment(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->attachmentRepositoryMock->attachmentsInSignatureBook[] = $this->attachmentRepositoryMock->attachment;

        $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
        $this->assertSame('A_TRA', $this->attachmentRepositoryMock->attachment->getStatus());
        $this->assertTrue($this->createVersionServiceMock->mainResourceUpdated);
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCanExecuteActionIfAttachmentsListIsEmpty(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->attachmentRepositoryMock->attachmentsInSignatureBook = [];

        $result = $this->interruptCircuitAction->execute(
            $this->mainResourceRepositoryMock->mainResource->getResId(),
            [],
            $basketOwner,
            1,
            1,
            $this->data
        );
        $this->assertTrue($result);
        $this->assertTrue($this->createVersionServiceMock->mainResourceUpdated);
    }
}
