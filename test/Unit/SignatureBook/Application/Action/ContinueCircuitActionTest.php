<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief ContinueCircuitActionTest class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\SignatureBook\Application\Action;

use MaarchCourrier\Core\Domain\Basket\Problem\BasketNotFoundProblem;
use MaarchCourrier\Core\Domain\Group\Problem\GroupDoesNotExistProblem;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\Problem\MainResourceDoesNotExistProblem;
use MaarchCourrier\SignatureBook\Application\Action\Checker\SignatureBookActionPermissionChecker;
use MaarchCourrier\SignatureBook\Application\Resource\CreateAnnotatedResourceVersion;
use MaarchCourrier\SignatureBook\Application\Resource\UpdateResourceContentInSignatoryBook;
use MaarchCourrier\SignatureBook\Application\Resource\UseCase\CreateAnnotatedVersionAndSynchroInSignatoryBook;
use MaarchCourrier\DiffusionList\Domain\ListInstance;
use MaarchCourrier\Core\Domain\DiffusionList\Mode;
use MaarchCourrier\SignatureBook\Domain\Problem\Action\ConnectedUserCannotPerformActionInBasketProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\CurrentTokenIsNotFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\DataToBeSentToTheParapheurAreEmptyProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\DigitalSignatureIsMandatoryProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\NoDocumentsInSignatureBookForThisId;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotCreateNewResourceVersionProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\Resource\CannotUpdateResourceContentInSignatoryBookProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureIsMandatoryProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureNotAppliedProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\StampSignatureForbiddenProblem;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketClauseServiceMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\RedirectBasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Group\Mock\GroupRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\MaarchParapheurSignatureServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Repository\VisaWorkflowRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\CreateVersionServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\MaarchParapheurResourceServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Spy\UpdateWorkflowInSignatureBookSpy;
use MaarchCourrier\User\Domain\User;
use PHPUnit\Framework\TestCase;
use MaarchCourrier\SignatureBook\Application\Action\ContinueCircuitAction;

class ContinueCircuitActionTest extends TestCase
{
    private ContinueCircuitAction $continueCircuitAction;
    private CurrentUserInformationsMock $currentUserRepositoryMock;
    private SignatureServiceJsonConfigLoaderMock $configLoaderMock;
    private MaarchParapheurSignatureServiceMock $signatureServiceMock;
    private MainResourceRepositoryMock $mainResourceRepositoryMock;
    private AttachmentRepositoryMock $attachmentRepositoryMock;
    private VisaWorkflowRepositoryMock $visaWorkflowRepositoryMock;
    private UpdateWorkflowInSignatureBookSpy $updateWorkflowInSignatureBookSpy;
    private CreateVersionServiceMock $createVersionServiceMock;

    private array $dataMainDocument = [
        "resId"                  => 1,
        "documentId"             => 4,
        "certificate"            => 'certificate',
        "signatures"             => [
            'signatures1' => 'signature'
        ],
        "hashSignature"          => "a41584bdd99fbfeabc7b45f6fa89a4fa075b3070d44b869af35cea87a1584caa568f696d0c9dabad2481dfb
            bc016fd3562fa009d1b3f3cb31e76adfe5cd5b6026a30d5c1bf78e0d85250bd3709ac45a48276242abf3840f55f00ccbade965c202b
            e107c2df02622974c795bb07537de9a8df6cf0c9497c08f261e89ee4617bec",
        "signatureContentLength" => 30000,
        "signatureFieldName"     => "Signature",
        "tmpUniqueId"            => 4,
        'cookieSession'          => "PHPSESSID=n9dskdn94ndz23nn"
    ];

    private array $dataAttachment = [
        "resId"                  => 1,
        "isAttachment"           => true,
        "documentId"             => 5,
        "certificate"            => 'certificate',
        "signatures"             => [
            'signatures1' => 'signature'
        ],
        "hashSignature"          => "a41584bdd99fbfeabc7b45f6fa89a4fa075b3070d44b869af35cea87a1584caa568f696d0c9dabad2481dfb
            bc016fd3562fa009d1b3f3cb31e76adfe5cd5b6026a30d5c1bf78e0d85250bd3709ac45a48276242abf3840f55f00ccbade965c202b
            e107c2df02622974c795bb07537de9a8df6cf0c9497c08f261e89ee4617bec",
        "signatureContentLength" => 30000,
        "signatureFieldName"     => "Signature",
        "tmpUniqueId"            => 4,
        'cookieSession'          => "PHPSESSID=n9dskdn94ndz23nn"
    ];

    protected function setUp(): void
    {
        $this->currentUserRepositoryMock = new CurrentUserInformationsMock();
        $this->configLoaderMock = new SignatureServiceJsonConfigLoaderMock();
        $this->signatureServiceMock = new MaarchParapheurSignatureServiceMock();

        $this->mainResourceRepositoryMock = new MainResourceRepositoryMock();
        $this->attachmentRepositoryMock = new AttachmentRepositoryMock();
        $this->visaWorkflowRepositoryMock = new VisaWorkflowRepositoryMock();
        $this->updateWorkflowInSignatureBookSpy = new UpdateWorkflowInSignatureBookSpy();
        $this->createVersionServiceMock = new CreateVersionServiceMock();

        $this->mainResourceRepositoryMock->mainResource =
            (new MainResource())
                ->setResId(1)
                ->setTypist((new User())->setId(13))
                ->setSubject('Courrier test');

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


        // Ajout du certificat électronique pour le document principal
        $this->dataMainDocument['certificate'] = 'certificate';
        $this->dataMainDocument['hashSignature'] = 'a41584bdd99fbfeabc7b45f6fa89a4fa075b3070d44b869af35cea87a1584caa568f696d0c9dabad2481dfb
            bc016fd3562fa009d1b3f3cb31e76adfe5cd5b6026a30d5c1bf78e0d85250bd3709ac45a48276242abf3840f55f00ccbade965c202b
            e107c2df02622974c795bb07537de9a8df6cf0c9497c08f261e89ee4617bec';

        // Ajout de la griffe pour le document principal
        $this->dataMainDocument['signatures'] = [
            'signatures1' => 'signature'
        ];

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

        $this->continueCircuitAction = new ContinueCircuitAction(
            $this->currentUserRepositoryMock,
            $this->signatureServiceMock,
            $this->configLoaderMock,
            $this->mainResourceRepositoryMock,
            $this->visaWorkflowRepositoryMock,
            $this->updateWorkflowInSignatureBookSpy,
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
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     */
    public function testCanSignMainDocumentAndAttachmentIfAllDataAreSet(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $result = $this->continueCircuitAction->execute(
            1,
            ["digitalCertificate" => true, "1" => [$this->dataMainDocument, $this->dataAttachment]],
            [],
            $basketOwner,
            1,
            1
        );
        self::assertTrue($result);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws NoDocumentsInSignatureBookForThisId
     */
    public function testCannotSignIfThereIsNotDocumentInDataForSelectedResId(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->expectException(NoDocumentsInSignatureBookForThisId::class);
        $this->continueCircuitAction->execute(2, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws SignatureNotAppliedProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws MainResourceDoesNotExistProblem
     */
    public function testCannotSignIfMainResourceDoesNotExist(): void
    {
        $this->mainResourceRepositoryMock->mainResource = null;
        $basketOwner = (new User())
            ->setId(13);
        $this->expectException(MainResourceDoesNotExistProblem::class);
        $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     */
    public function testCannotSignWhenConnectedUserIsNotTheCurrentUserStepInWorkflow(): void
    {
        $this->currentUserRepositoryMock->userId = 10;
        $basketOwner = (new User())
            ->setId(13);
        $this->expectException(ConnectedUserCannotPerformActionInBasketProblem::class);
        $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws BasketNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     */
    public function testCannotSignInAMonitoringBasketIfTheConnectedUserNotTheCurrentUserStepInWorkflow(): void
    {
        $this->mainResourceRepositoryMock->mainResource->setTypist((new User())->setId(10));
        $this->currentUserRepositoryMock->userId = 13;
        $basketOwner = (new User())
            ->setId(13);
        $this->expectException(ConnectedUserCannotPerformActionInBasketProblem::class);
        $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws SignatureBookNoConfigFoundProblem
     */
    public function testCannotSignIfTheSignatureBookConfigIsNotFound(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->configLoaderMock->signatureServiceConfigLoader = null;
        $this->expectException(SignatureBookNoConfigFoundProblem::class);
        $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws StampSignatureForbiddenProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws BasketNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws CurrentTokenIsNotFoundProblem
     */
    public function testCannotSignIfNoTokenIsFound(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->currentUserRepositoryMock->token = '';
        $this->expectException(CurrentTokenIsNotFoundProblem::class);
        $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws StampSignatureForbiddenProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws BasketNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws SignatureNotAppliedProblem
     */
    public function testCannotSignIfDuringTheApplicationOfTheSignatureAnErrorOccurred(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->signatureServiceMock->applySignature = ['errors' => 'An error has occurred'];
        $this->expectException(SignatureNotAppliedProblem::class);
        $this->continueCircuitAction->execute(
            1,
            ["digitalCertificate" => true, "1" => [$this->dataMainDocument]],
            [],
            $basketOwner,
            1,
            1
        );
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     */
    public function testCannotSignIfMandatoryDataIsEmpty(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $dataMainDocument = [
            "documentId"             => 4,
            "certificate"            => 'certificate',
            "signatures"             => [],
            "hashSignature"          => "",
            "signatureContentLength" => 0,
            "signatureFieldName"     => "",
            "tmpUniqueId"            => 4,
            'cookieSession'          => "n9dskdn94ndz23nn",
            'mergeData'              => []
        ];
        $this->expectException(DataToBeSentToTheParapheurAreEmptyProblem::class);
        $this->expectExceptionObject(
            new DataToBeSentToTheParapheurAreEmptyProblem(
                ['resId', 'hashSignature']
            )
        );
        $this->continueCircuitAction->execute(
            1,
            ["digitalCertificate" => true, "1" => [$dataMainDocument]],
            [],
            $basketOwner,
            1,
            1
        );
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws SignatureIsMandatoryProblem
     */
    public function testCannotExecuteActionAsSignatoryWithoutStampAndWithoutCertificate(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->dataMainDocument['certificate'] = '';
        $this->dataMainDocument['hashSignature'] = '';

        // Ajout de la griffe pour le document principal
        $this->dataMainDocument['signatures'] = [];

        $this->expectException(SignatureIsMandatoryProblem::class);
        $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws DigitalSignatureIsMandatoryProblem
     */
    public function testCannotExecuteActionAsSignatoryWithoutCertificateOnCertifiedDocument(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->dataMainDocument['certificate'] = '';
        $this->dataMainDocument['hashSignature'] = '';

        $externalState = ["hasDigitalSignature" => true];
        $this->mainResourceRepositoryMock->mainResource
            ->setExternalDocumentId(99)
            ->setExternalState($externalState);


        $this->expectException(DigitalSignatureIsMandatoryProblem::class);
        $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws BasketNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     * @throws StampSignatureForbiddenProblem
     */
    public function testCannotExecuteActionAsVisaUserWithStampOnCertifiedDocument(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->visaWorkflowRepositoryMock->listInstance->setItemMode(Mode::VISA);

        $this->dataMainDocument['certificate'] = '';
        $this->dataMainDocument['hashSignature'] = '';

        $externalState = ["hasDigitalSignature" => true];
        $this->mainResourceRepositoryMock->mainResource
            ->setExternalDocumentId(99)
            ->setExternalState($externalState);

        $this->expectException(StampSignatureForbiddenProblem::class);
        $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws BasketNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     */
    public function testCanExecuteActionAsVisaUserWithStampOnNotCertifiedDocument(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->visaWorkflowRepositoryMock->listInstance->setItemMode(Mode::VISA);
        $externalState = ["hasDigitalSignature" => false];
        $this->mainResourceRepositoryMock->mainResource
            ->setExternalState($externalState);

        $result = $this->continueCircuitAction->execute(1, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
        $this->assertTrue($result);
    }

    public function currentStepPayloadDataWithoutDigitalCertificateProvider(): array
    {
        return [
            'Of main document' => [
                'inputData' => [
                    "digitalCertificate"             => false,
                    $this->dataMainDocument['resId'] => [$this->dataMainDocument]
                ]
            ],
            'Of attachment'    => [
                'inputData' => [
                    "digitalCertificate"           => false,
                    $this->dataAttachment['resId'] => [$this->dataAttachment]
                ]
            ]
        ];
    }

    /**
     * @dataProvider currentStepPayloadDataWithoutDigitalCertificateProvider
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws StampSignatureForbiddenProblem
     * @throws BasketNotFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws CannotCreateNewResourceVersionProblem
     */
    public function testCanChangeTheCurrentWorkflowStepFromSignatoryToViewerWithNoDigitalCertificate(
        array $inputData
    ): void {
        unset(
            $this->dataMainDocument['certificate'],
            $this->dataMainDocument['hashSignature'],
            $this->dataMainDocument['signatureContentLength'],
            $this->dataMainDocument['cookieSession'],
            $this->dataMainDocument['tmpUniqueId']
        );
        $this->dataMainDocument['signatures'] = [];

        $listinstance = (new ListInstance())
            ->setResId(1)
            ->setSequence(1)
            ->setItemId(10)
            ->setItemType('user_id')
            ->setSignatory(false)
            ->setItemMode(Mode::SIGN)
            ->setRequestedSignature(true)
            ->setListInstanceId(1);
        $this->visaWorkflowRepositoryMock->listInstance = $listinstance;
        $this->visaWorkflowRepositoryMock->activeWorkflow[] = $listinstance;

        $basketOwner = (new User())
            ->setId(13);
        $this->continueCircuitAction->execute(1, $inputData, [], $basketOwner, 1, 1);

        $this->assertNotEmpty($this->updateWorkflowInSignatureBookSpy->passedResourcesWithListInstance);
        $this->assertSame(
            Mode::VISA->value,
            $this->updateWorkflowInSignatureBookSpy->passedResourcesWithListInstance[1][0]['item_mode']
        );
    }

    public function currentStepPayloadDataWithDigitalCertificateProvider(): array
    {
        return [
            'Of main document' => [
                'inputData' => [
                    "digitalCertificate"             => true,
                    $this->dataMainDocument['resId'] => [$this->dataMainDocument]
                ]
            ],
            'Of attachment'    => [
                'inputData' => [
                    "digitalCertificate"           => true,
                    $this->dataAttachment['resId'] => [$this->dataAttachment]
                ]
            ]
        ];
    }

    /**
     * @dataProvider currentStepPayloadDataWithDigitalCertificateProvider
     * @throws CurrentTokenIsNotFoundProblem
     * @throws CannotUpdateResourceContentInSignatoryBookProblem
     * @throws SignatureIsMandatoryProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws GroupDoesNotExistProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws BasketNotFoundProblem
     * @throws SignatureBookNoConfigFoundProblem
     * @throws ResourceDoesNotExistProblem
     * @throws CannotCreateNewResourceVersionProblem
     */
    public function testCannotChangeTheCurrentWorkflowStepFromSignatoryToViewerWithDigitalCertificate(
        array $inputData
    ): void {
        $listinstance = (new ListInstance())
            ->setResId(1)
            ->setSequence(1)
            ->setItemId(10)
            ->setItemType('user_id')
            ->setSignatory(false)
            ->setItemMode(Mode::SIGN)
            ->setRequestedSignature(true)
            ->setListInstanceId(1);
        $this->visaWorkflowRepositoryMock->listInstance = $listinstance;
        $this->visaWorkflowRepositoryMock->activeWorkflow[] = $listinstance;

        $basketOwner = (new User())
            ->setId(13);
        $this->continueCircuitAction->execute(1, $inputData, [], $basketOwner, 1, 1);

        $this->assertEmpty(
            $this->updateWorkflowInSignatureBookSpy->passedResourcesWithListInstance
        );
    }
}
