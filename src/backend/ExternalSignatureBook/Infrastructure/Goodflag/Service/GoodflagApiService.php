<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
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
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\GoodflagInstanceConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagInstanceConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagWorkflowInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotAddSignaturePositionsProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreateBlobProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagApiCouldNotCreatePartsProblem;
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
                "stepType"         => "signature",
                "recipients"       => [],
                "validityPeriod"   => $this->goodflagConfig->getOptions()['validityPeriod'] ?? 8553600000,
                "invitePeriod"     => $this->goodflagConfig->getOptions()['invitePeriod'] ?? 86400000,
                "maxInvites"       => 1,
                "sendDownloadLink" => true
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
                "/api/workflows/" . $workflow->getId(),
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

    /**
     * @param GoodflagWorkflowInterface $workflow
     * @param string $documentPath
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotCreateBlobProblem
     * @throws Exception
     */
    public function createDocumentBlob(
        GoodflagWorkflowInterface $workflow,
        string $documentPath
    ): CurlErrorInterface|array {
        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/workflows/" . $workflow->getId() . "/blobs",
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/octet-stream'],
            'method'     => 'POST',
            'body'       => file_get_contents($documentPath)
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Document blob creation failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotCreateBlobProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }
        return $curlResponse['response'];
    }

    /**
     * @param GoodflagWorkflowInterface $workflow
     * @param GoodflagInstanceConfig $templateGoodflag
     * @param string $blobId
     * @param string $documentFilename
     * @param bool $isAnnexDocument
     * @return CurlErrorInterface|array
     * @throws GoodflagApiCouldNotCreatePartsProblem
     * @throws Exception
     */
    public function createDocumentPart(
        GoodflagWorkflowInterface $workflow,
        GoodflagInstanceConfigInterface $templateGoodflag,
        string $blobId,
        string $documentFilename,
        bool $isAnnexDocument
    ): CurlErrorInterface|array {
        $body = [
            "parts" => [
                [
                    "blobs"       => [$blobId],
                    "contentType" => "application/pdf",
                    "filename"    => $documentFilename
                ]
            ]
        ];

        if ($isAnnexDocument) {
            $ignAttachments = "false";
            $signatureProfileId = "";
        } else {
            $ignAttachments = "true";
            $signatureProfileId = $templateGoodflag->getSignatureProfileId();
        }

        $curlResponse = CurlModel::exec([
            'url'        => $this->goodflagConfig->getUrl() . "/api/workflows/" . $workflow->getId() .
                "/blobs/parts?createDocuments=true&ignoreAttachments={$ignAttachments}&unzip=false&convertToPdf=false" .
                "&signatureProfileId=$signatureProfileId",
            'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
            'headers'    => ['Content-Type: application/json'],
            'method'     => 'POST',
            'body'       => json_encode($body)
        ]);

        if ($curlResponse['code'] != 200) {
            $this->logger->error(
                '[Goodflag API] Document parts creation failed',
                ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
            );
            throw new GoodflagApiCouldNotCreatePartsProblem(
                $curlResponse['errors'],
                $curlResponse['code']
            );
        }
        return $curlResponse['response'];
    }

    /**
     * @param string $documentId
     * @param array $signaturePositions
     * @return CurlErrorInterface|bool
     * @throws Exception
     */
    public function addSignaturePositionsToDocumentPart(
        string $documentId,
        array $signaturePositions
    ): CurlErrorInterface|bool {
        if (!empty($signaturePositions)) {
            $body = [
                "pdfSignatureFields" => $signaturePositions
            ];

            $curlResponse = CurlModel::exec([
                'url'        => $this->goodflagConfig->getUrl() . "/api/documents/{$documentId}",
                'bearerAuth' => ['token' => $this->goodflagConfig->getAccessToken()],
                'headers'    => ['Content-Type: application/json'],
                'method'     => 'PATCH',
                'body'       => json_encode($body)
            ]);

            if ($curlResponse['code'] != 200) {
                $this->logger->error(
                    '[Goodflag API] Add signature positions failed',
                    ['httpCode' => $curlResponse['code'], 'errors' => $curlResponse['errors']]
                );
                throw new GoodflagApiCouldNotAddSignaturePositionsProblem(
                    $curlResponse['errors'],
                    $curlResponse['code']
                );
            }
        }
        return true;
    }
}
