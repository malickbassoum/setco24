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
            "id"         => "wbe_9nGNKiMJ2hbcMvmeBwKYfdvV",
            "tenantId"   => "ten_5Q7zXYfHM3xTM9iPP91bEmtK",
            "userId"     => "usr_LyPdnCmyP74EvcNCwBfpfCVg",
            "webhookId"  => "wbh_Q3Ep94TizPZjSGqXLom3R5Kf",
            "workflowId" => "wfl_5ChJPRb95paGatvPEtkLXhbB",
            "eventType"  => "workflowFinished",
            "created"    => 1756475665823,
            "updated"    => 1756476188641
        ];
    }

    public function testWebhookIsValid(): void
    {

    }

    public function testCannotCheckWebhookValidationIfConfigurationIsMissing(): void
    {

    }

    public function testWebhookIsInvalidIfWebhookEventIsNotFound(): void
    {

    }

    public function testWebhookIsInvalidIfTenantIdIsNotOur(): void
    {

    }

    public function testWebhookIsInvalidIfWebhookEventCreationDateIsTooOld(): void
    {

    }

    public function testWebhookIsInvalidIfWebhookEventWorkflowIdIsNotFound(): void
    {

    }
}
