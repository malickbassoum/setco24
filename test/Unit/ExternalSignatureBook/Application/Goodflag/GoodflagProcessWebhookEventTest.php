<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Process Webhook Event Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use DateTimeImmutable;
use MaarchCourrier\Attachment\Domain\Attachment;
use MaarchCourrier\Attachment\Domain\AttachmentType;
use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\DocumentStorage\Domain\Document;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCheckWebhookEvent;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagProcessWebhookEvent;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveAndSaveSignedFile;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveUsersProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagWehbookEventNotValid;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagWorkflowIdNotFound;
use MaarchCourrier\History\Application\AddHistoryRecord;
use MaarchCourrier\MainResource\Domain\MainResource;
use MaarchCourrier\Tests\Unit\Attachment\Mock\AttachmentRepositoryMock;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagWorkflowDatabaseServiceMock;
use MaarchCourrier\Tests\Unit\History\Mock\HistoryRepositoryMock;
use MaarchCourrier\Tests\Unit\MainResource\Mock\MainResourceRepositoryMock;
use MaarchCourrier\Tests\Unit\Note\Mock\NoteRepositoryMock;
use MaarchCourrier\Tests\Unit\Notification\NotificationsEventsServiceSpy;
use MaarchCourrier\Tests\Unit\SignatureBook\Mock\Resource\CreateVersionServiceMock;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

class GoodflagProcessWebhookEventTest extends TestCase
{
    public GoodflagProcessWebhookEvent $goodflagProcessWebhookEvent;
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;
    public GoodflagWorkflowDatabaseServiceMock $goodflagWorkflowDatabaseService;
    public HistoryRepositoryMock $historyRepositoryMock;
    public NoteRepositoryMock $noteRepositoryMock;
    public CreateVersionServiceMock $createVersionServiceMock;
    public MainResourceRepositoryMock $mainResourceRepository;
    public AttachmentRepositoryMock $attachmentRepository;

    protected function setUp(): void
    {
        $logger = new NullLogger();
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();

        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration(
            $this->configurationRepository
        );

        $goodflagCheckWebhookEvent = new GoodflagCheckWebhookEvent(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService
        );

        $this->goodflagWorkflowDatabaseService = new GoodflagWorkflowDatabaseServiceMock();
        $this->mainResourceRepository = new MainResourceRepositoryMock();
        $this->attachmentRepository = new AttachmentRepositoryMock();

        $this->historyRepositoryMock = new HistoryRepositoryMock();
        $this->noteRepositoryMock = new NoteRepositoryMock();

        $this->createVersionServiceMock = new CreateVersionServiceMock();

        $this->goodflagProcessWebhookEvent = new GoodflagProcessWebhookEvent(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService,
            $goodflagCheckWebhookEvent,
            $this->mainResourceRepository,
            $this->attachmentRepository,
            $this->goodflagWorkflowDatabaseService,
            new AddHistoryRecord($logger, $this->historyRepositoryMock, new NotificationsEventsServiceSpy()),
            $this->noteRepositoryMock,
            new GoodflagRetrieveAndSaveSignedFile(
                $goodflagRetrieveConfiguration,
                $this->goodflagApiService,
                $this->goodflagWorkflowDatabaseService,
                $this->mainResourceRepository,
                $this->attachmentRepository,
                $this->createVersionServiceMock,
            )
        );

        $this->goodflagApiService->webhookEvent = [
            "id"         => "usr_currentUserId",
            "tenantId"   => "ten_currentUserTenantId",
            "userId"     => "usr_currentUserId",
            "webhookId"  => "wbh_Q3Ep94TizPZjSGqXLom3R5Kf",
            "workflowId" => "wfl_workflow_id",
            "eventType"  => "workflowFinished",
            "created"    => time(),
            "updated"    => time()
        ];

        $this->goodflagApiService->currentWorkflow = [
            "created" => 1756384832318,
            "started" => 1756384833583,
            "steps"   => [
                [
                    "logs"               => [
                        [
                            "created"   => 1756384833583,
                            "operation" => "start"
                        ],
                        [
                            "created"   => 1756384833583,
                            "operation" => "notifyWorkflowStarted"
                        ],
                        [
                            "created"        => 1756384833625,
                            "operation"      => "invite",
                            "recipientEmail" => "mailContact@mail.fr"
                        ],
                        [
                            "created"        => 1756384887326,
                            "reason"         => "Motif de refus",
                            "operation"      => "refuse",
                            "recipientEmail" => "mailContact@mail.fr"
                        ],
                        [
                            "created"        => 1756384887326,
                            "operation"      => "notifyRecipientRefused",
                            "recipientEmail" => "mailContact@mail.fr"
                        ]
                    ],
                    "maxInvites"         => 1,
                    "recipients"         => [
                        [
                            "comments"      => "",
                            "consentPageId" => "cop_consentPageId",
                            "country"       => "FR",
                            "email"         => "mailContact@mail.fr",
                            "firstName"     => "PrenomContact",
                            "lastName"      => "NomContact",
                            "phoneNumber"   => ""
                        ]
                    ],
                    "requiredRecipients" => 1
                ]
            ],
            "updated" => 1756385809899
        ];

        $this->mainResourceRepository->mainResource = (new MainResource())->setResId(100)
            ->setExternalId(['goodflag' => 'wfl_workflow_id', 'signatureBookId' => 'doc_document_id'])
            ->setExternalState(
                [
                    "signatureBookWorkflow" => [
                        "workflow"  => [
                            [
                                "mode"      => "sign",
                                "step"      => 1,
                                "type"      => "externalSignatory",
                                "email"     => "mailContact@mail.fr",
                                "country"   => "FR",
                                "lastname"  => "NomContact",
                                "required"  => true,
                                "firstname" => "PrenomContact"
                            ]
                        ],
                        "fetchDate" => "2025-08-29T14:35:51+02:00"
                    ]
                ]
            );

        $this->attachmentRepository->attachment = (new Attachment())
            ->setResId(1)
            ->setTitle('Demande de document')
            ->setChrono('MAARCH/2024/1')
            ->setStatus('A_TRA')
            ->setMainResource($this->mainResourceRepository->mainResource)
            ->setRelation(1)
            ->setType(
                (new AttachmentType())
                    ->setType('response_project')
                    ->setLabel('Projet de réponse')
                    ->setSignable(true)
            )
            ->setDocument(
                (new Document())
                    ->setDocserverId('docserver-id')
                    ->setFileName('the-file.pdf')
                    ->setPath('file-path/')
                    ->setFileExtension('pdf')
                    ->setFingerprint('123azertyuiop')
            )
            ->setCreationDate(new DateTimeImmutable())
            ->setModificationDate(new DateTimeImmutable())
            ->setExternalId($this->mainResourceRepository->mainResource->getExternalId())
            ->setExternalState($this->mainResourceRepository->mainResource->getExternalState());

        $this->configurationRepository->configurationValue = [
            "url"         => "https://urlGoodflag.com",
            "templates"   => [
                [
                    "id"                 => "test_91e9032f_20250718151447",
                    "label"              => "test",
                    "description"        => "Description du template 1",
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
    }

    /**
     * @return void
     * @throws GoodflagWehbookEventNotValid
     * @throws ResourceDoesNotExistProblem
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWorkflowIdNotFound
     */
    public function testCannotProcessWebhookEventIfWebhookIsInvalid(): void
    {
        $this->goodflagApiService->webhookEvent['tenantId'] = 'ten_badTenantId';
        $this->expectExceptionObject(new GoodflagWehbookEventNotValid('webhook_event_id'));
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientRefused',
            time()
        );
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanProcessRecipientRefusedEventForMainDocument(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100]
        ];

        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "reason"         => "Motif de refus",
                "operation"      => "refuse",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientRefused",
                "recipientEmail" => "mailContact@mail.fr"
            ]
        ];
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientRefused',
            time()
        );

        $this->assertTrue($this->historyRepositoryMock->isHistorySaved);
        $this->assertEquals(
            "[Goodflag] Refus de signature du parapheur par PrenomContact NomContact",
            $this->historyRepositoryMock->newRecord->getInfo()
        );
        $this->assertEquals(100, $this->historyRepositoryMock->newRecord->getRecordId());
        $this->assertEquals(
            "[Goodflag] Motif de refus par PrenomContact NomContact : Motif de refus",
            $this->noteRepositoryMock->newNote->getNoteText()
        );
        $this->assertEquals(100, $this->noteRepositoryMock->newNote->getIdentifier());
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanProcessRecipientRefusedEventForAttachment(): void
    {
        $this->goodflagWorkflowDatabaseService->attachmentsWithWorkflowId = [
            ["res_id" => 1]
        ];

        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "reason"         => "Motif de refus",
                "operation"      => "refuse",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientRefused",
                "recipientEmail" => "mailContact@mail.fr"
            ]
        ];
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientRefused',
            time()
        );

        $this->assertTrue($this->historyRepositoryMock->isHistorySaved);
        $this->assertEquals(
            "[Goodflag] Refus de signature du parapheur par PrenomContact NomContact",
            $this->historyRepositoryMock->newRecord->getInfo()
        );
        $this->assertEquals(100, $this->historyRepositoryMock->newRecord->getRecordId());
        $this->assertEquals(
            "[Goodflag] Motif de refus par PrenomContact NomContact : Motif de refus",
            $this->noteRepositoryMock->newNote->getNoteText()
        );
        $this->assertEquals(100, $this->noteRepositoryMock->newNote->getIdentifier());
    }

    public function testCanProcessRecipientRefusedEventWithUserRecipient(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100]
        ];

        $externalState = $this->mainResourceRepository->mainResource->getExternalState();
        $externalState['signatureBookWorkflow']['workflow'][0]['id'] = 'usr_recipientUserId';
        unset($externalState['signatureBookWorkflow']['workflow'][0]['email']);
        unset($externalState['signatureBookWorkflow']['workflow'][0]['lastname']);
        unset($externalState['signatureBookWorkflow']['workflow'][0]['firstname']);
        $this->mainResourceRepository->mainResource->setExternalState($externalState);

        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"         => 1756384833625,
                "operation"       => "invite",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ],
            [
                "created"         => 1756384887326,
                "reason"          => "Motif de refus",
                "operation"       => "refuse",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ],
            [
                "created"         => 1756384887326,
                "operation"       => "notifyRecipientRefused",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ]
        ];

        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientRefused',
            time()
        );

        $this->assertTrue($this->historyRepositoryMock->isHistorySaved);
        $this->assertEquals(
            "[Goodflag] Refus de signature du parapheur par PrenomUser NomUser",
            $this->historyRepositoryMock->newRecord->getInfo()
        );
        $this->assertEquals(100, $this->historyRepositoryMock->newRecord->getRecordId());
        $this->assertEquals(
            "[Goodflag] Motif de refus par PrenomUser NomUser : Motif de refus",
            $this->noteRepositoryMock->newNote->getNoteText()
        );
        $this->assertEquals(100, $this->noteRepositoryMock->newNote->getIdentifier());
    }

    public function testCannotProcessRecipientRefusedEventWithUserRecipientOnRetrieveUserError(): void
    {
        $this->goodflagApiService->curlRequestRetrieveUserError = "Error on retrieve user";
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100]
        ];

        $externalState = $this->mainResourceRepository->mainResource->getExternalState();
        $externalState['signatureBookWorkflow']['workflow'][0]['id'] = 'usr_recipientUserId';
        unset($externalState['signatureBookWorkflow']['workflow'][0]['email']);
        unset($externalState['signatureBookWorkflow']['workflow'][0]['lastname']);
        unset($externalState['signatureBookWorkflow']['workflow'][0]['firstname']);
        $this->mainResourceRepository->mainResource->setExternalState($externalState);

        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"         => 1756384833625,
                "operation"       => "invite",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ],
            [
                "created"         => 1756384887326,
                "reason"          => "Motif de refus",
                "operation"       => "refuse",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ],
            [
                "created"         => 1756384887326,
                "operation"       => "notifyRecipientRefused",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ]
        ];

        $this->expectExceptionObject(new GoodflagApiCouldNotRetrieveUsersProblem(
            "Error on retrieve user",
            400
        ));
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientRefused',
            time()
        );
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCannotProcessRecipientRefusedEventIfWorkflowIdIsNotFound(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [];
        $this->goodflagWorkflowDatabaseService->attachmentsWithWorkflowId = [];

        $this->goodflagApiService->webhookEvent['eventType'] = 'recipientRefused';
        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "reason"         => "Motif de refus",
                "operation"      => "refuse",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientRefused",
                "recipientEmail" => "mailContact@mail.fr"
            ]
        ];

        $this->expectExceptionObject(new GoodflagWorkflowIdNotFound('wfl_workflow_id'));
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientRefused',
            time()
        );
        $this->assertFalse($this->historyRepositoryMock->isHistorySaved);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanProcessRecipientFinishedEventForMainDocument(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100]
        ];

        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "evidenceId"     => "evi_evidenceProofId",
                "operation"      => "sign",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientFinished",
                "recipientEmail" => "mailContact@mail.fr"
            ]
        ];
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientFinished',
            time()
        );

        $this->assertTrue($this->historyRepositoryMock->isHistorySaved);
        $this->assertEquals(
            "[Goodflag] Signature du parapheur par PrenomContact NomContact",
            $this->historyRepositoryMock->newRecord->getInfo()
        );
        $this->assertEquals(100, $this->historyRepositoryMock->newRecord->getRecordId());
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanProcessRecipientFinishedEventForAttachment(): void
    {
        $this->goodflagWorkflowDatabaseService->attachmentsWithWorkflowId = [
            ["res_id" => 1]
        ];

        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "evidenceId"     => "evi_evidenceProofId",
                "operation"      => "sign",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientFinished",
                "recipientEmail" => "mailContact@mail.fr"
            ]
        ];
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientFinished',
            time()
        );

        $this->assertTrue($this->historyRepositoryMock->isHistorySaved);
        $this->assertEquals(
            "[Goodflag] Signature du parapheur par PrenomContact NomContact",
            $this->historyRepositoryMock->newRecord->getInfo()
        );
        $this->assertEquals(100, $this->historyRepositoryMock->newRecord->getRecordId());
    }

    public function testCanProcessRecipientFinishedEventWithUserRecipient(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100]
        ];

        $externalState = $this->mainResourceRepository->mainResource->getExternalState();
        $externalState['signatureBookWorkflow']['workflow'][0]['id'] = 'usr_recipientUserId';
        unset($externalState['signatureBookWorkflow']['workflow'][0]['email']);
        unset($externalState['signatureBookWorkflow']['workflow'][0]['lastname']);
        unset($externalState['signatureBookWorkflow']['workflow'][0]['firstname']);
        $this->mainResourceRepository->mainResource->setExternalState($externalState);

        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"         => 1756384833625,
                "operation"       => "invite",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ],
            [
                "created"        => 1756384887326,
                "evidenceId"     => "evi_evidenceProofId",
                "operation"      => "sign",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ],
            [
                "created"         => 1756384887326,
                "operation"       => "notifyRecipientRefused",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ]
        ];

        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientFinished',
            time()
        );

        $this->assertTrue($this->historyRepositoryMock->isHistorySaved);
        $this->assertEquals(
            "[Goodflag] Signature du parapheur par PrenomUser NomUser",
            $this->historyRepositoryMock->newRecord->getInfo()
        );
        $this->assertEquals(100, $this->historyRepositoryMock->newRecord->getRecordId());
    }

    public function testCannotProcessRecipientFinishedEventWithUserRecipientOnRetrieveUserError(): void
    {
        $this->goodflagApiService->curlRequestRetrieveUserError = "Error on retrieve user";
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100]
        ];

        $externalState = $this->mainResourceRepository->mainResource->getExternalState();
        $externalState['signatureBookWorkflow']['workflow'][0]['id'] = 'usr_recipientUserId';
        unset($externalState['signatureBookWorkflow']['workflow'][0]['email']);
        unset($externalState['signatureBookWorkflow']['workflow'][0]['lastname']);
        unset($externalState['signatureBookWorkflow']['workflow'][0]['firstname']);
        $this->mainResourceRepository->mainResource->setExternalState($externalState);

        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"         => 1756384833625,
                "operation"       => "invite",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ],
            [
                "created"        => 1756384887326,
                "evidenceId"     => "evi_evidenceProofId",
                "operation"      => "sign",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ],
            [
                "created"         => 1756384887326,
                "operation"       => "notifyRecipientFinished",
                "recipientEmail"  => "mailContact@mail.fr",
                "recipientUserId" => "usr_recipientUserId"
            ]
        ];

        $this->expectExceptionObject(new GoodflagApiCouldNotRetrieveUsersProblem(
            "Error on retrieve user",
            400
        ));
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientFinished',
            time()
        );
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCannotProcessRecipientFinishedEventIfWorkflowIdIsNotFound(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [];
        $this->goodflagWorkflowDatabaseService->attachmentsWithWorkflowId = [];

        $this->goodflagApiService->webhookEvent['eventType'] = 'recipientRefused';
        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "evidenceId"     => "evi_evidenceProofId",
                "operation"      => "sign",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientFinished",
                "recipientEmail" => "mailContact@mail.fr"
            ]
        ];

        $this->expectExceptionObject(new GoodflagWorkflowIdNotFound('wfl_workflow_id'));
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientFinished',
            time()
        );
        $this->assertFalse($this->historyRepositoryMock->isHistorySaved);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanProcessWorkflowStoppedEvent(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100]
        ];

        $this->goodflagApiService->webhookEvent['eventType'] = 'workflowStopped';
        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "reason"         => "Motif de refus",
                "operation"      => "refuse",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientRefused",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStopped"
            ]
        ];

        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'workflowStopped',
            time()
        );

        $this->assertTrue($this->goodflagApiService->workflowArchived);
        $this->assertSame('REJ_SIGN', $this->mainResourceRepository->newStatus);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanProcessWorkflowFinishedEventForMainResource(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100, "documentid" => "doc_document_id"]
        ];
        $this->goodflagApiService->webhookEvent['eventType'] = 'workflowFinished';
        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "evidenceId"     => "evi_evidenceProofId",
                "operation"      => "sign",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientFinished",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowFinished"
            ]
        ];

        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'workflowFinished',
            time()
        );

        $this->assertTrue($this->goodflagApiService->workflowArchived);

        $this->assertTrue($this->historyRepositoryMock->isHistorySaved);
        $this->assertEquals(
            "[Goodflag] Parapheur terminé",
            $this->historyRepositoryMock->newRecord->getInfo()
        );
        $this->assertEquals(100, $this->historyRepositoryMock->newRecord->getRecordId());

        $this->assertTrue($this->createVersionServiceMock->mainResourceUpdated);
        $this->assertFalse($this->createVersionServiceMock->attachmentUpdated);
        $this->assertSame('EENV', $this->mainResourceRepository->newStatus);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCanProcessWorkflowFinishedEventForAttachment(): void
    {
        $this->goodflagWorkflowDatabaseService->attachmentsWithWorkflowId = [
            ["res_id" => 1, "documentid" => "doc_document_id"]
        ];
        $this->goodflagApiService->webhookEvent['eventType'] = 'workflowFinished';
        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ],
            [
                "created"        => 1756384833625,
                "operation"      => "invite",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "evidenceId"     => "evi_evidenceProofId",
                "operation"      => "sign",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"        => 1756384887326,
                "operation"      => "notifyRecipientFinished",
                "recipientEmail" => "mailContact@mail.fr"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowFinished"
            ]
        ];

        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'workflowFinished',
            time()
        );

        $this->assertTrue($this->goodflagApiService->workflowArchived);

        $this->assertTrue($this->historyRepositoryMock->isHistorySaved);
        $this->assertEquals(
            "[Goodflag] Parapheur terminé",
            $this->historyRepositoryMock->newRecord->getInfo()
        );
        $this->assertEquals(100, $this->historyRepositoryMock->newRecord->getRecordId());
        $this->assertTrue($this->createVersionServiceMock->attachmentUpdated);
        $this->assertFalse($this->createVersionServiceMock->mainResourceUpdated);
        $this->assertSame('EENV', $this->mainResourceRepository->newStatus);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCannotProcessWorkflowFinishedIfMainResourceNotFound(): void
    {
        $this->mainResourceRepository->mainResource = null;

        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
            ["res_id" => 100, "documentid" => "doc_document_id"]
        ];
        $this->goodflagApiService->webhookEvent['eventType'] = 'workflowFinished';
        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ]
        ];

        $this->expectExceptionObject(new ResourceDoesNotExistProblem());
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'workflowFinished',
            time()
        );
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws GoodflagWorkflowIdNotFound
     * @throws ResourceDoesNotExistProblem
     */
    public function testCannotProcessWorkflowFinishedIfAttachmentNotFound(): void
    {
        $this->attachmentRepository->attachmentNotExists = true;

        $this->goodflagWorkflowDatabaseService->attachmentsWithWorkflowId = [
            ["res_id" => 100, "documentid" => "doc_document_id"]
        ];
        $this->goodflagApiService->webhookEvent['eventType'] = 'workflowFinished';
        $this->goodflagApiService->currentWorkflow['steps'][0]['logs'] = [
            [
                "created"   => 1756384833583,
                "operation" => "start"
            ],
            [
                "created"   => 1756384833583,
                "operation" => "notifyWorkflowStarted"
            ]
        ];

        $this->expectExceptionObject(new ResourceDoesNotExistProblem());
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'workflowFinished',
            time()
        );
    }
}
