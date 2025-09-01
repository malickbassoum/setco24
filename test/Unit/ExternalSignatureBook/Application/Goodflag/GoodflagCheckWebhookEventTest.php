<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Check Webhook Event Test class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\Tests\Unit\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagCheckWebhookEvent;
use MaarchCourrier\ExternalSignatureBook\Application\Goodflag\GoodflagRetrieveConfiguration;
use MaarchCourrier\ExternalSignatureBook\Domain\ExternalSignatureBookType;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveWebhookEventProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\ExternalSignatureBookConfigServiceMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagCheckWebhookEventTest extends TestCase
{
    public GoodflagCheckWebhookEvent $goodflagCheckWebhookEvent;
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;
    public ExternalSignatureBookConfigServiceMock $externalSignatureBookConfigServiceMock;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();
        $this->externalSignatureBookConfigServiceMock = new ExternalSignatureBookConfigServiceMock();
        $this->externalSignatureBookConfigServiceMock->useConfig = ExternalSignatureBookType::GOODFLAG;
        $this->externalSignatureBookConfigServiceMock->useGoodflagConfig = true;

        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration(
            $this->configurationRepository,
            $this->externalSignatureBookConfigServiceMock
        );

        $this->goodflagCheckWebhookEvent = new GoodflagCheckWebhookEvent(
            $goodflagRetrieveConfiguration,
            $this->goodflagApiService
        );

        $this->goodflagApiService->webhookEvent = [
            "id"         => "usr_currentUserId",
            "tenantId"   => "ten_currentUserTenantId",
            "userId"     => "usr_currentUserId",
            "webhookId"  => "wbh_Q3Ep94TizPZjSGqXLom3R5Kf",
            "workflowId" => "wfl_5ChJPRb95paGatvPEtkLXhbB",
            "eventType"  => "workflowFinished",
            "created"    => time(),
            "updated"    => time()
        ];
    }

    public function testWebhookIsValid(): void
    {
        $isValid = $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');
        $this->assertTrue($isValid);
    }

    /**
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testCannotCheckWebhookValidationIfConfigurationIsMissing(): void
    {
        $this->configurationRepository->doesExist = false;
        $this->expectExceptionObject(new GoodflagConfigNotFoundProblem());
        $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');
    }

    public function testWebhookIsInvalidIfErrorOnWebhookEventRetrieval(): void
    {
        $this->goodflagApiService->curlRequestRetrieveWebhookEventError = "Error on retrieve webhook event";
        $this->expectExceptionObject(new GoodflagApiCouldNotRetrieveWebhookEventProblem(
            "Error on retrieve webhook event",
            400
        ));
        $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');
    }

    public function testWebhookIsInvalidIfWebhookEventIsNotFound(): void
    {
        $this->goodflagApiService->webhookEvent = [];
        $isValid = $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');
        $this->assertFalse($isValid);
    }

    public function testWebhookIsInvalidIfTenantIdIsNotOur(): void
    {
        $this->goodflagApiService->webhookEvent['tenantId'] = 'ten_badTenantId';
        $isValid = $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');

        $this->assertFalse($isValid);
    }

    public function testWebhookIsInvalidIfWebhookEventCreationDateIsTooOld(): void
    {
        $this->goodflagApiService->webhookEvent['created'] = time() - 1000000;
        $this->goodflagApiService->webhookEvent['updated'] = time() - 1000000;

        $isValid = $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');

        $this->assertFalse($isValid);
    }

    /*public function testWebhookIsInvalidIfWebhookEventWorkflowIdIsNotFound(): void
    {
        $isValid = $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');

        $this->assertFalse($isValid);
    }*/
}
