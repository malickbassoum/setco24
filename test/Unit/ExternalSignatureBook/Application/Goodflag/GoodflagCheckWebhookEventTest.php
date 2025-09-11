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
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveWebhookEventProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\Tests\Unit\Core\Mock\ConfigurationRepositoryMock;
use MaarchCourrier\Tests\Unit\ExternalSignatureBook\Mock\Goodflag\GoodflagApiServiceMock;
use PHPUnit\Framework\TestCase;

class GoodflagCheckWebhookEventTest extends TestCase
{
    public GoodflagCheckWebhookEvent $goodflagCheckWebhookEvent;
    public ConfigurationRepositoryMock $configurationRepository;
    public GoodflagApiServiceMock $goodflagApiService;

    protected function setUp(): void
    {
        $this->configurationRepository = new ConfigurationRepositoryMock();
        $this->goodflagApiService = new GoodflagApiServiceMock();

        $goodflagRetrieveConfiguration = new GoodflagRetrieveConfiguration(
            $this->configurationRepository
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

    /**
     * @throws GoodflagConfigNotFoundProblem
     */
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

    /**
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testWebhookIsInvalidIfErrorOnWebhookEventRetrieval(): void
    {
        $this->goodflagApiService->curlRequestRetrieveWebhookEventError = "Error on retrieve webhook event";
        $this->expectExceptionObject(new GoodflagApiCouldNotRetrieveWebhookEventProblem(
            "Error on retrieve webhook event",
            400
        ));
        $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');
    }

    /**
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testWebhookIsInvalidIfWebhookEventIsNotFound(): void
    {
        $this->goodflagApiService->webhookEvent = [];
        $isValid = $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');
        $this->assertFalse($isValid);
    }

    /**
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testWebhookIsInvalidIfTenantIdIsNotOur(): void
    {
        $this->goodflagApiService->webhookEvent['tenantId'] = 'ten_badTenantId';
        $isValid = $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');

        $this->assertFalse($isValid);
    }

    /**
     * @throws GoodflagConfigNotFoundProblem
     */
    public function testWebhookIsInvalidIfWebhookEventCreationDateIsTooOld(): void
    {
        $this->goodflagApiService->webhookEvent['created'] = time() - 1000000;
        $this->goodflagApiService->webhookEvent['updated'] = time() - 1000000;

        $isValid = $this->goodflagCheckWebhookEvent->isValid('webhook_event_id');

        $this->assertFalse($isValid);
    }
}
