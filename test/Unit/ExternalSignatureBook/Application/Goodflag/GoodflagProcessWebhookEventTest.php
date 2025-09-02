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

        $this->goodflagProcessWebhookEvent = new GoodflagProcessWebhookEvent(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService,
            $goodflagCheckWebhookEvent,
            $mainResourceRepository,
            $attachmentRepository,
            $this->goodflagWorkflowDatabaseService,
            new AddHistoryRecord($logger, new HistoryRepositoryMock(), new NotificationsEventsServiceSpy()),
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
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientRefused',
            time()
        );
    }

    public function testCannotProcessRecipientRefusedEventIfWorkflowIdIsNotFound(): void
    {
        $this->goodflagApiService->currentWorkflow = [];
        $this->expectExceptionObject(new GoodflagWorkflowIdNotFound('webhook_event_id'));
        $this->goodflagProcessWebhookEvent->execute(
            'webhook_event_id',
            'recipientRefused',
            time()
        );
    }
}
