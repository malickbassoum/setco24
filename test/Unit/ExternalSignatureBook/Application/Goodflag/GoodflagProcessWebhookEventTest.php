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

use MaarchCourrier\Core\Domain\MainResource\Problem\ResourceDoesNotExistProblem;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCheckWebhookEvent;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagProcessWebhookEvent;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveAndSaveSignedFile;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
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

    protected function setUp(): void
    {
        $logger = new NullLogger();
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();
        $externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $externalSignatureBookConfigServiceMock->useConfig = ExternalSignatureBookType::GOODFLAG;
        $externalSignatureBookConfigServiceMock->useGoodflagConfig = true;

        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration(
            $this->configurationRepository,
            $externalSignatureBookConfigServiceMock
        );

        $goodflagCheckWebhookEvent = new GoodflagCheckWebhookEvent(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService
        );

        $this->goodflagWorkflowDatabaseService = new GoodflagWorkflowDatabaseServiceMock();
        $mainResourceRepository = new MainResourceRepositoryMock();
        $attachmentRepository = new AttachmentRepositoryMock();

        $this->historyRepositoryMock = new HistoryRepositoryMock();

        $this->goodflagProcessWebhookEvent = new GoodflagProcessWebhookEvent(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService,
            $goodflagCheckWebhookEvent,
            $mainResourceRepository,
            $attachmentRepository,
            $this->goodflagWorkflowDatabaseService,
            new AddHistoryRecord($logger, $this->historyRepositoryMock, new NotificationsEventsServiceSpy()),
            new NoteRepositoryMock(),
            new GoodflagRetrieveAndSaveSignedFile(
                $goodflagRetrieveConfiguration,
                $this->goodflagApiService,
                $this->goodflagWorkflowDatabaseService,
                $mainResourceRepository,
                $attachmentRepository,
                new CreateVersionServiceMock()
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

        $mainResourceRepository->mainResource = (new MainResource())->setResId(1)
            ->setExternalId(['goodflag' => 'wfl_workflow_id', 'signatureBookId' => 'doc_document_id'])
            ->setExternalState(
                [
                    "signatureBookWorkflow" => [
                        "workflow" => [
                            [
                                "mode" => "sign",
                                "step" => 1,
                                "type" => "externalSignatory",
                                "email" => "mailContact@mail.fr",
                                "country" => "FR",
                                "lastname" => "NomContact",
                                "required" => true,
                                "firstname" => "PrenomContact"
                            ]
                        ],
                        "fetchDate" => "2025-08-29T14:35:51+02:00"
                    ]
                ]
            );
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
    public function testCanProcessRecipientRefusedEvent(): void
    {
        $this->goodflagWorkflowDatabaseService->resourcesWithWorkflowId = [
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
    }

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
    }
}
