<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Api Service class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Infrastructure\Goodflag\Service;

use Exception;
use MaarchCourrier\Core\Domain\Port\CurlErrorInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagInstanceConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagWorkflowInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreateWorkflowProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveContactsProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveCurrentUserInfosProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveSignatureProfilesProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotRetrieveUsersProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotStartWorkflowProblem;
use Psr\Log\LoggerInterface;
use SrcCore\models\CurlModel;

class GoodflagApiService implements GoodflagApiServiceInterface
{
    private GoodflagConfigInterface $goodflagConfig;

    /**
     * @param LoggerInterface $logger
     */
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    /**
     * @param GoodflagConfigInterface $goodflagConfig
     * @param GoodflagInstanceConfigInterface|null $goodflagInstanceConfig
     * @return void
     */
    public function setConfig(
        GoodflagConfigInterface $goodflagConfig,
        ?GoodflagInstanceConfigInterface $goodflagInstanceConfig = null
    ): void {
        $this->goodflagConfig = $goodflagConfig;
    }

    /**
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotRetrieveSignatureProfilesProblem
     * @throws Exception
     */
    public function retrieveSignatureProfiles(): CurlErrorInterface|array
    {
        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/signatureProfiles",
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET'
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Retrieve signature profiles failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotRetrieveSignatureProfilesProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }

        return $curlResponse['response']['items'];
    }

    /**
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotRetrieveSignatureProfilesProblem
     * @throws Exception
     */
    public function retrieveConsentPages(): CurlErrorInterface|array
    {
        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/consentPages",
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET'
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Retrieve consent pages failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotRetrieveSignatureProfilesProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }

        return $curlResponse['response']['items'];
    }

    /**
     * @param string|null $search
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotRetrieveContactsProblem
     * @throws Exception
     */
    public function retrieveContacts(?string $search): CurlErrorInterface|array
    {
        $filter = (!empty($search)) ? "?text=$search" : "";
        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/contacts" . $filter,
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET'
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Retrieve contacts failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotRetrieveContactsProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }

        return $curlResponse['response']['items'];
    }

    /**
     * @param string|null $search
     * @return CurlErrorInterface|array
     * @throws Exception
     */
    public function retrieveUsers(?string $search): CurlErrorInterface|array
    {
        $filter = (!empty($search)) ? "&text=$search" : "";

        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() .
                "/api/users?items.isDisabled=false&sortBy=items.lastName" . $filter,
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET'
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Retrieve users failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotRetrieveUsersProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }

        return $curlResponse['response']['items'];
    }


    /**
     * @param string $contactId
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotRetrieveContactsProblem
     * @throws Exception
     */
    public function retrieveSpecificContact(string $contactId): CurlErrorInterface|array
    {
        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/contacts/" . $contactId,
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET'
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Retrieve contacts failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotRetrieveContactsProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }

        return $curlResponse['response'];
    }

    /**
     * @throws GoodflagApiCouldNotRetrieveCurrentUserInfosProblem
     * @throws Exception
     */
    public function setCurrentUserInformations(): void
    {
        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/users/me",
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'GET'
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Retrieve current user informations failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotRetrieveCurrentUserInfosProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }

        $this->goodflagConfig->setUsrId($curlResponse['response']['id']);
        $this->goodflagConfig->setTenantId($curlResponse['response']['tenantId']);
    }

    /**
     * @param GoodflagWorkflowInterface $workflow
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotCreateWorkflowProblem
     * @throws GoodflagApiCouldNotRetrieveCurrentUserInfosProblem
     * @throws Exception
     */
    public function createWorkflow(GoodflagWorkflowInterface $workflow): CurlErrorInterface|array
    {
        if (empty($this->goodflagConfig->getUsrId())) {
            $this->setCurrentUserInformations();
        }

        $steps = [];
        foreach ($workflow->getSteps() as $step) {
            $currentStep = [
                "stepType"           => "signature",
                "recipients"         => [],
                "validityPeriod"     => 8553600000,
                "sendDownloadLink"   => true
            ];
            $isSignatureRequired = false;
            foreach ($step as $workflowItem) {
                $currentRecipient = [
                    "consentPageId" => $workflowItem->getConsentPageId()
                ];
                if (!empty($workflowItem->getId())) {
                    $currentRecipient['userId'] = $workflowItem->getId();
                } else {
                    $currentRecipient['firstName'] = $workflowItem->getFirstName();
                    $currentRecipient['lastName'] = $workflowItem->getLastName();
                    $currentRecipient['email'] = $workflowItem->getEmail();
                    if (!empty($workflowItem->getPhone())) {
                        $currentRecipient['phoneNumber'] = $workflowItem->getPhone();
                    }
                    if (!empty($workflowItem->getCountry())) {
                        $currentRecipient['country'] = $workflowItem->getCountry();
                    }
                }

                $currentStep['recipients'][] = $currentRecipient;

                $isSignatureRequired = $workflowItem->isRequired();
            }

            if ($isSignatureRequired) {
                $currentStep['requiredRecipients'] = count($currentStep['recipients']);
            } else {
                $currentStep['requiredRecipients'] = 1;
            }

            $steps[] = $currentStep;
        }

        $body = [
            "name"  => $workflow->getName(),
            "steps" => $steps,
        ];

        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() .
                "/api/users/" . $this->goodflagConfig->getUsrId() . "/workflows",
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'POST',
            'body'       => json_encode($body)
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Workflow creation failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotCreateWorkflowProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }
        return $curlResponse['response'];
    }

    /**
     * @param GoodflagWorkflowInterface $workflow
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotStartWorkflowProblem
     * @throws Exception
     */
    public function startWorkflow(GoodflagWorkflowInterface $workflow): CurlErrorInterface|array
    {
        $body = [
            "workflowStatus" => "started"
        ];

        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() .
                "/api/users/" . $this->goodflagConfig->getUsrId() . "/workflows/" . $workflow->getId(),
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'PATCH',
            'body'       => json_encode($body)
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Workflow start failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotStartWorkflowProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }
        return $curlResponse['response'];
    }

    public function createDocumentBlob(GoodflagWorkflowInterface $workflow, string $documentPath): CurlErrorInterface|array
    {
        // TODO: Implement createDocumentBlob() method.
        return [];
    }

    public function createDocumentPart(GoodflagWorkflowInterface $workflow, string $blobId, string $documentFilename, bool $isAnnexDocument): CurlErrorInterface|array
    {
        // TODO: Implement createDocumentPart() method.
        return [];
    }

    public function addSignaturePositionsToDocumentPart(string $documentPartId, array $signaturePositions): CurlErrorInterface|array
    {
        // TODO: Implement addSignaturePositionsToDocumentPart() method.
        return [];
    }
}
