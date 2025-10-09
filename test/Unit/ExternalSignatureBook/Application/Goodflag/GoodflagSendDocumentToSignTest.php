<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Send Document To Sign Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Attachment\AttachmentNotFoundProblem;
use MaarchCourrier\Core\Domain\Problem\ParameterMustBeGreaterThanZeroException;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocServerDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\DocumentFingerprintDoesNotMatchInDocServerProblem;
use MaarchCourrier\DocumentStorage\Domain\Problem\FileNotFoundInDocServerProblem;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagSendDocumentToSign;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreateBlobProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreatePartsProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreateWorkflowProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveContactsProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagTemplateIdNotFound;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\MainResource\Domain\Problem\MainResourceDoesNotExistProblem;
use MaarchCourrier\Tests\app\resource\Mock\ResourceFileMock;
use MaarchCourrier\Tests\Unit\Attachment\AttachmentFileRetrieverFactoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\DocumentStorage\Mock\FileSystemServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagWorkflowDatabaseServiceMock;
use MaarchCourrier\Tests\Unit\MainResource\Factory\RetrieveMainResourceFileFactoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\User\Mock\CurrentUserInformationsMock;
use PHPUnit\Framework\TestCase;
use Resource\Domain\Exceptions\ConvertedResultException;
use Resource\Domain\Exceptions\ResourceDocserverDoesNotExistException;
use Resource\Domain\Exceptions\ResourceDoesNotExistException;
use Resource\Domain\Exceptions\ResourceFailedToGetDocumentFromDocserverException;
use Resource\Domain\Exceptions\ResourceFingerPrintDoesNotMatchException;
use Resource\Domain\Exceptions\ResourceHasNoFileException;
use Resource\Domain\Exceptions\ResourceNotFoundInDocserverException;

class GoodflagSendDocumentToSignTest extends TestCase
{
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;
    public MainResourceRepositoryMock $mainResourceRepository;
    public GoodflagWorkflowDatabaseServiceMock $goodflagWorkflowDatabaseService;
    public GoodflagSendDocumentToSign $goodflagSendDocumentToSign;
    public RetrieveMainResourceFileFactoryMock $retrieveMainResourceFileFactory;
    public AttachmentFileRetrieverFactoryMock $attachmentFileRetrieverFactory;
    public FileSystemServiceMock $fileSystemService;
    public CurrentUserInformationsMock $currentUserInformations;

    public array $steps = [];

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();

        $this->goodflagApiService = new GoodflagApiServiceMock();
        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration(
            $this->configurationRepository,
            new ExternalSignatureBookConfigServiceMock()
        );

        $this->mainResourceRepository = new MainResourceRepositoryMock();
        $this->goodflagWorkflowDatabaseService = new GoodflagWorkflowDatabaseServiceMock();

        $this->fileSystemService = new FileSystemServiceMock();
        $this->retrieveMainResourceFileFactory = new RetrieveMainResourceFileFactoryMock();
        $this->attachmentFileRetrieverFactory = new AttachmentFileRetrieverFactoryMock();

        $this->retrieveMainResourceFileFactory::$resourceFileMock = null;
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = null;

        $this->currentUserInformations = new CurrentUserInformationsMock();

        $this->goodflagSendDocumentToSign = new GoodflagSendDocumentToSign(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService,
            $this->mainResourceRepository,
            $this->retrieveMainResourceFileFactory,
            $this->attachmentFileRetrieverFactory,
            $this->goodflagWorkflowDatabaseService,
            $this->currentUserInformations
        );

        $this->steps = [
            [
                "correspondentId"      => "con_goodflagcontactid",
                "resId"                => 100,
                "mainDocument"         => false,
                "sequence"             => 0,
                "action"               => "sign",
                "signatureMode"        => "sign",
                "signaturePositions"   => [
                    [
                        "sequence"     => 0,
                        "page"         => 1,
                        "positionX"    => 51.4,
                        "positionY"    => 75.95473833097596,
                        "mainDocument" => false,
                        "resId"        => 1000
                    ]
                ],
                "datePositions"        => [],
                "externalInformations" => null,
                "step"                 => 1,
                "isSignatureRequired"  => true
            ],
            [
                "correspondentId"      => "usr_goodflaguserid",
                "resId"                => 100,
                "mainDocument"         => false,
                "sequence"             => 1,
                "action"               => "sign",
                "signatureMode"        => "sign",
                "signaturePositions"   => [
                    [
                        "sequence"     => 0,
                        "page"         => 1,
                        "positionX"    => 51.4,
                        "positionY"    => 25.95473833097596,
                        "mainDocument" => false,
                        "resId"        => 1000
                    ]
                ],
                "datePositions"        => [],
                "externalInformations" => null,
                "step"                 => 1,
                "isSignatureRequired"  => true
            ],
            [
                "resId"                => 100,
                "mainDocument"         => false,
                "sequence"             => 2,
                "action"               => "sign",
                "signatureMode"        => "sign",
                "signaturePositions"   => [
                    [
                        "sequence"     => 0,
                        "page"         => 1,
                        "positionX"    => 11.4,
                        "positionY"    => 25.95473833097596,
                        "mainDocument" => false,
                        "resId"        => 1000
                    ]
                ],
                "datePositions"        => [],
                "externalInformations" => [
                    "email"     => "emailcontacttest@mail.com",
                    "phone"     => "+33012456789",
                    "firstname" => "Bernard",
                    "lastname"  => "PASCONTENT",
                    "role"      => "sign",
                    "sourceId"  => 1,
                    "type"      => "goodflag",
                ],
                "step"                 => 2,
                "isSignatureRequired"  => true
            ],
            [
                "correspondentId"      => "con_goodflagcontactid",
                "resId"                => 100,
                "mainDocument"         => true,
                "sequence"             => 0,
                "action"               => "sign",
                "signatureMode"        => "sign",
                "signaturePositions"   => [
                    [
                        "sequence"     => 0,
                        "page"         => 1,
                        "positionX"    => 51.4,
                        "positionY"    => 75.95473833097596,
                        "mainDocument" => true,
                        "resId"        => 100
                    ]
                ],
                "datePositions"        => [],
                "externalInformations" => null,
                "step"                 => 1,
                "isSignatureRequired"  => true
            ],
            [
                "correspondentId"      => "usr_goodflaguserid",
                "resId"                => 100,
                "mainDocument"         => true,
                "sequence"             => 1,
                "action"               => "sign",
                "signatureMode"        => "sign",
                "signaturePositions"   => [
                    [
                        "sequence"     => 0,
                        "page"         => 1,
                        "positionX"    => 51.4,
                        "positionY"    => 25.95473833097596,
                        "mainDocument" => true,
                        "resId"        => 100
                    ]
                ],
                "datePositions"        => [],
                "externalInformations" => null,
                "step"                 => 1,
                "isSignatureRequired"  => true
            ],
            [
                "resId"                => 100,
                "mainDocument"         => true,
                "sequence"             => 2,
                "action"               => "sign",
                "signatureMode"        => "sign",
                "signaturePositions"   => [
                    [
                        "sequence"     => 0,
                        "page"         => 1,
                        "positionX"    => 11.4,
                        "positionY"    => 25.95473833097596,
                        "mainDocument" => true,
                        "resId"        => 100
                    ]
                ],
                "datePositions"        => [],
                "externalInformations" => [
                    "email"     => "emailcontacttest@mail.com",
                    "phone"     => "+33012456789",
                    "firstname" => "Bernard",
                    "lastname"  => "PASCONTENT",
                    "role"      => "sign",
                    "sourceId"  => 1,
                    "type"      => "goodflag",
                ],
                "step"                 => 2,
                "isSignatureRequired"  => true
            ]
        ];

        $this->configurationRepository->configurationValue = [
            "url"         => "https://urlGoodflag.com",
            "templates"   => [
                [
                    "id"                 => "test_91e9032f_20250718151447",
                    "label"              => "test",
                    "description"        => "",
                    "consentPageId"      => "cop_consentPageTest1",
                    "signatureProfileId" => "sip_signatureProfileTest1"
                ],
                [
                    "id"                 => "nouveau_template_780f5b02_20250718163312",
                    "label"              => "Nouveau template",
                    "description"        => "Description du template",
                    "consentPageId"      => "cop_consentPageTest2",
                    "signatureProfileId" => "sip_signatureProfileTest2"
                ]
            ],
            "accessToken" => "act_accessTokenContent",
            "options"     => [
                "optionOtp"              => true,
                "invitePeriod"           => 86400000,
                "validityPeriod"         => 604800000,
                "workflowStoppedStatus"  => "REJ_SIGN",
                "workflowFinishedStatus" => "EENV"
            ]
        ];

        $this->currentUserInformations->userId = 99;

        $this->mainResourceRepository->mainResource = (new MainResource())
            ->setResId(100)
            ->setSubject('Courrier Test')
            ->setDocument(
                (new Document())
                    ->setDocserverId('docserver-id')
                    ->setFileName('the-file.pdf')
                    ->setPath('file-path/')
                    ->setFileExtension('pdf')
                    ->setFingerprint('FINGERPRINT_MAIN_DOCUMENT')
            );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfGoodflagConfigurationNotFound(): void
    {
        $this->configurationRepository->doesExist = false;

        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagSendDocumentToSign->execute(100, 'test_91e9032f_20250718151447', $this->steps);
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfGoodflagTemplateNotFound(): void
    {
        $this->expectExceptionObject(new GoodflagTemplateIdNotFound('test_unexistant'));
        $this->goodflagSendDocumentToSign->execute(100, 'test_unexistant', $this->steps);
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfMainResourceNotFound(): void
    {
        $this->mainResourceRepository->mainResource = null;

        $this->expectExceptionObject(new MainResourceDoesNotExistProblem());
        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfAttachmentFingerprintDoesNotMatch(): void
    {
        $this->fileSystemService->fingerPrint = 'NOT_MATCHING_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;

        $this->expectExceptionObject(new DocumentFingerPrintDoesNotMatchInDocServerProblem());
        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfMainResourceFingerprintDoesNotMatch(): void
    {
        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;

        $this->retrieveMainResourceFileFactory::$resourceFileMock = new ResourceFileMock();
        $this->retrieveMainResourceFileFactory::$resourceFileMock->documentFingerprint = 'NOT_MATCHING_FINGERPRINT';

        $this->expectExceptionObject(new ResourceFingerPrintDoesNotMatchException());
        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfErrorOnGoodflagCreateWorkflowRequest(): void
    {
        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;
        $this->retrieveMainResourceFileFactory::$resourceFileMock = new ResourceFileMock();

        $this->goodflagApiService->curlRequestCreateWorkflowError = 'Error on create workflow';

        $this->expectExceptionObject(
            new GoodflagApiCouldNotCreateWorkflowProblem(
                'Error on create workflow',
                400
            )
        );

        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfErrorOnGoodflagCreateBlobRequest(): void
    {
        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;
        $this->retrieveMainResourceFileFactory::$resourceFileMock = new ResourceFileMock();

        $this->goodflagApiService->curlRequestBlobError = 'Error on create blob';

        $this->expectExceptionObject(
            new GoodflagApiCouldNotCreateBlobProblem(
                'Error on create blob',
                400
            )
        );

        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfErrorOnGoodflagCreatePartRequest(): void
    {
        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;
        $this->retrieveMainResourceFileFactory::$resourceFileMock = new ResourceFileMock();

        $this->goodflagApiService->curlRequestPartError = 'Error on create parts';

        $this->expectExceptionObject(
            new GoodflagApiCouldNotCreatePartsProblem(
                'Error on create parts',
                400
            )
        );

        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCannotExecuteActionIfErrorOnGoodflagRetrieveContactRequest(): void
    {
        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;
        $this->retrieveMainResourceFileFactory::$resourceFileMock = new ResourceFileMock();

        $this->goodflagApiService->curlRequestRetrieveContactError = 'Error on retrieve contact';

        $this->expectExceptionObject(
            new GoodflagApiCouldNotRetrieveContactsProblem(
                'Error on retrieve contact',
                400
            )
        );

        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws ConvertedResultException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testCanExecuteActionWithMainResourceAndAttachment(): void
    {
        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;
        $this->retrieveMainResourceFileFactory::$resourceFileMock = new ResourceFileMock();

        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );

        $this->assertCount(2, $this->goodflagApiService->workflowCreated->getSteps());
        $this->assertCount(2, $this->goodflagApiService->workflowCreated->getSteps()[1]);
        $this->assertCount(1, $this->goodflagApiService->workflowCreated->getSteps()[2]);

        $this->assertTrue($this->goodflagApiService->blobCreated);
        $this->assertTrue($this->goodflagApiService->partCreated);
        $this->assertSame(2, $this->goodflagApiService->nbPartToSign);
        $this->assertSame(0, $this->goodflagApiService->nbPartAnnex);

        $this->assertSame('usr_newUserCreated', $this->goodflagApiService->userCreated);
        $this->assertTrue($this->goodflagApiService->ownerUpdated);
        $this->assertTrue($this->goodflagApiService->workflowStarted);
        $this->assertTrue($this->goodflagWorkflowDatabaseService->saveWorkflowInfosToDatabaseCalledForAttachment);
        $this->assertTrue($this->goodflagWorkflowDatabaseService->saveWorkflowInfosToDatabaseCalledForLetterbox);
    }

    /**
     * @throws GoodflagConfigNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws AttachmentNotFoundProblem
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceNotFoundInDocserverException
     * @throws ResourceHasNoFileException
     * @throws ResourceDoesNotExistException
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ResourceDocserverDoesNotExistException
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     */
    public function testCanExecuteActionWithAttachmentOnly(): void
    {
        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;

        unset($this->steps[3]);
        unset($this->steps[4]);
        unset($this->steps[5]);

        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );

        $this->assertCount(2, $this->goodflagApiService->workflowCreated->getSteps());
        $this->assertCount(2, $this->goodflagApiService->workflowCreated->getSteps()[1]);
        $this->assertCount(1, $this->goodflagApiService->workflowCreated->getSteps()[2]);

        $this->assertTrue($this->goodflagApiService->blobCreated);
        $this->assertTrue($this->goodflagApiService->partCreated);
        $this->assertSame(1, $this->goodflagApiService->nbPartToSign);
        $this->assertSame(1, $this->goodflagApiService->nbPartAnnex);
        $this->assertSame('usr_newUserCreated', $this->goodflagApiService->userCreated);
        $this->assertTrue($this->goodflagApiService->ownerUpdated);
        $this->assertTrue($this->goodflagApiService->workflowStarted);
        $this->assertTrue($this->goodflagWorkflowDatabaseService->saveWorkflowInfosToDatabaseCalledForAttachment);
        $this->assertFalse($this->goodflagWorkflowDatabaseService->saveWorkflowInfosToDatabaseCalledForLetterbox);
    }

    /**
     * @return void
     * @throws AttachmentNotFoundProblem
     * @throws ConvertedResultException
     * @throws DocServerDoesNotExistProblem
     * @throws DocumentFingerprintDoesNotMatchInDocServerProblem
     * @throws FileNotFoundInDocServerProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws ParameterMustBeGreaterThanZeroException
     * @throws ResourceDocserverDoesNotExistException
     * @throws ResourceDoesNotExistException
     * @throws ResourceFailedToGetDocumentFromDocserverException
     * @throws ResourceFingerPrintDoesNotMatchException
     * @throws ResourceHasNoFileException
     * @throws ResourceNotFoundInDocserverException
     */
    public function testOwnerIsNotCreatedIfUserGoodflagAlreadyExistOnSendResource(): void
    {
        $this->goodflagApiService->returnUsers[0]['email'] =
            $this->currentUserInformations->getFullCurrentUser()->getMail();

        $this->fileSystemService->fingerPrint = 'CONVERTED_FILE_FINGERPRINT';
        $this->attachmentFileRetrieverFactory::$fileSystemServiceMock = $this->fileSystemService;
        $this->retrieveMainResourceFileFactory::$resourceFileMock = new ResourceFileMock();

        $this->goodflagSendDocumentToSign->execute(
            100,
            'test_91e9032f_20250718151447',
            $this->steps
        );

        $this->assertNull($this->goodflagApiService->userCreated);
        $this->assertTrue($this->goodflagApiService->ownerUpdated);
    }
}
