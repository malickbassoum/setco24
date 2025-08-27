<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Check Webhook Event class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;

class GoodflagCheckWebhookEvent
{
    public function __construct(
        private readonly GoodflagRetrieveConfiguration $goodflagConfiguration,
        private readonly GoodflagApiServiceInterface $goodflagApiService
    ) {
    }

    /**
     * @param string $webhookEventId
     * @return bool
     * @throws GoodflagConfigNotFoundProblem
     */
    public function isValid(string $webhookEventId): bool
    {
        $config = $this->goodflagConfiguration->retrieveAccountConfiguration();
        $this->goodflagApiService->setConfig($config);

        $this->goodflagApiService->setCurrentUserInformations();

        $webhookEvent = $this->goodflagApiService->retrieveWebhookEvent($webhookEventId);
        if (!$webhookEvent) {
            return false;
        }

        if ($webhookEvent['tenantId'] !== $this->goodflagApiService->getConfig()->getTenantId()) {
            return false;
        }

        // 300 seconds = 5 minutes
        $currentTimestamp = time();
        $webhookTimestamp = $webhookEvent['updated'];
        if ($currentTimestamp - $webhookTimestamp > 300) {
            return false;
        }

        // TODO : Tester si le workflow renvoyé par l'event $webhookEvent['workflowId'] correspond bien à un circuit

        return true;
    }
}
