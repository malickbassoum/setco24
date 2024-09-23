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

use Exception;
use MaarchCourrier\Core\Domain\Basket\Problem\BasketNotFoundProblem;
use MaarchCourrier\Core\Domain\Group\Problem\GroupDoesNotExistProblem;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\Problem\MainResourceDoesNotExistProblem;
use MaarchCourrier\SignatureBook\Application\Action\Checker\SignatureBookActionPermissionChecker;
use MaarchCourrier\SignatureBook\Domain\ListInstance;
use MaarchCourrier\SignatureBook\Domain\Mode;
use MaarchCourrier\SignatureBook\Domain\Problem\Action\ConnectedUserCannotPerformActionInBasketProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\CurrentTokenIsNotFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\DataToBeSentToTheParapheurAreEmptyProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\DigitalSignatureIsMandatoryProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\NoDocumentsInSignatureBookForThisId;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureIsMandatoryProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureNotAppliedProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\SignatureBookNoConfigFoundProblem;
use MaarchCourrier\SignatureBook\Domain\Problem\StampSignatureForbiddenProblem;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketClauseServiceMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\BasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Basket\Mock\RedirectBasketRepositoryMock;
use MaarchCourrier\Tests\Unit\Group\Mock\GroupRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\CurrentUserInformationsMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\MaarchParapheurSignatureServiceMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Action\SignatureServiceJsonConfigLoaderMock;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Repository\VisaWorkflowRepositoryMock;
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
    private VisaWorkflowRepositoryMock $visaWorkflowRepositoryMock;
    private UpdateWorkflowInSignatureBookSpy $updateWorkflowInSignatureBookSpy;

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
        $this->visaWorkflowRepositoryMock = new VisaWorkflowRepositoryMock();
        $this->updateWorkflowInSignatureBookSpy = new UpdateWorkflowInSignatureBookSpy();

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
            )
        );
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
     */
    public function testCannotSignIfThereIsNotDocumentInDataForSelectedResId(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->expectException(NoDocumentsInSignatureBookForThisId::class);
        $this->continueCircuitAction->execute(2, ["1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
     * @throws MainResourceDoesNotExistProblem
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
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
     */
    public function testCannotSignIfDuringTheApplicationOfTheSignatureAnErrorOccurred(): void
    {
        $basketOwner = (new User())
            ->setId(13);
        $this->signatureServiceMock->applySignature = ['errors' => 'An error has occurred'];
        $this->expectException(SignatureNotAppliedProblem::class);
        $this->continueCircuitAction->execute(1, ["digitalCertificate" => true, "1" => [$this->dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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
            'cookieSession'          => "n9dskdn94ndz23nn"
        ];
        $this->expectException(DataToBeSentToTheParapheurAreEmptyProblem::class);
        $this->expectExceptionObject(
            new DataToBeSentToTheParapheurAreEmptyProblem(
                ['resId', 'hashSignature, signatureContentLength, signatureFieldName']
            )
        );
        $this->continueCircuitAction->execute(1, ["digitalCertificate" => true, "1" => [$dataMainDocument]], [], $basketOwner, 1, 1);
    }

    /**
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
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
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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

    /**
     * @return array[]
     */
    public function currentStepPayloadDataWithoutDigitalCertificateProvider(): array
    {
        return [
            'Of main document' => [
                'inputData' => [
                    "digitalCertificate" => false, $this->dataMainDocument['resId'] => [$this->dataMainDocument]
                ]
            ],
            'Of attachment' => [
                'inputData' => [
                    "digitalCertificate" => false, $this->dataAttachment['resId'] => [$this->dataAttachment]
                ]
            ]
        ];
    }

    /**
     * @dataProvider currentStepPayloadDataWithoutDigitalCertificateProvider
     *
     * @param array $inputData
     *
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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

    /**
     * @return array[]
     */
    public function currentStepPayloadDataWithDigitalCertificateProvider(): array
    {
        return [
            'Of main document' => [
                'inputData' => [
                    "digitalCertificate" => true, $this->dataMainDocument['resId'] => [$this->dataMainDocument]
                ]
            ],
            'Of attachment' => [
                'inputData' => [
                    "digitalCertificate" => true, $this->dataAttachment['resId'] => [$this->dataAttachment]
                ]
            ]
        ];
    }

    /**
     * @dataProvider currentStepPayloadDataWithDigitalCertificateProvider
     *
     * @param array $inputData
     *
     * @return void
     * @throws BasketNotFoundProblem
     * @throws ConnectedUserCannotPerformActionInBasketProblem
     * @throws CurrentTokenIsNotFoundProblem
     * @throws DataToBeSentToTheParapheurAreEmptyProblem
     * @throws DigitalSignatureIsMandatoryProblem
     * @throws GroupDoesNotExistProblem
     * @throws MainResourceDoesNotExistProblem
     * @throws NoDocumentsInSignatureBookForThisId
     * @throws SignatureBookNoConfigFoundProblem
     * @throws SignatureIsMandatoryProblem
     * @throws SignatureNotAppliedProblem
     * @throws StampSignatureForbiddenProblem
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
