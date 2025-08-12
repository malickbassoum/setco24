<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See the LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 * @brief Fast Api Service class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Infrastructure\Fast;

use Attachment\models\AttachmentModel;
use DateTimeImmutable;
use Exception;
use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentInterface;
use MaarchCourrier\Core\Domain\Curl\CurlRequest;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceInterface;
use MaarchCourrier\Core\Domain\Port\CurlServiceInterface;
use MaarchCourrier\Core\Domain\Problem\Curl\CurlRequestErrorProblem;
use MaarchCourrier\ExternalSignatureBook\Application\Fast\RetrieveConfig;
use MaarchCourrier\ExternalSignatureBook\Domain\Fast\Port\FastParapheurApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Fast\Port\FastParapheurConfigInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Port\CommonExternalSignatureBookApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\WorkflowItem;
use Resource\models\ResModel;
use SrcCore\models\DatabaseModel;

class FastApiService implements CommonExternalSignatureBookApiServiceInterface, FastParapheurApiServiceInterface
{
    public function __construct(
        private readonly RetrieveConfig $retrieveFastConfig,
        private readonly CurlServiceInterface $curlService
    ) {
    }

    private readonly FastParapheurConfigInterface $config;

    public function getName(): string
    {
        return 'Fast Parapheur';
    }

    public function loadConfig(): CommonExternalSignatureBookApiServiceInterface
    {
        $this->config = $this->retrieveFastConfig->get();
        return $this;
    }

    /**
     * @inheritDoc
     * @return WorkflowItem[]
     * @throws CurlRequestErrorProblem
     * @throws Exception
     */
    public function fetchDocumentWorkflow(MainResourceInterface|AttachmentInterface $resource): array
    {
        $fetchDate = new DateTimeImmutable($resource->getExternalState()['signatureBookWorkflow']['fetchDate']);
        $timeAgo = new DateTimeImmutable('-30 minutes');

        if (
            !empty($externalState['signatureBookWorkflow']['fetchDate']) &&
            $fetchDate->getTimestamp() >= $timeAgo->getTimestamp()
        ) {
            return $resource->getExternalState()['signatureBookWorkflow']['data'];
        }

        $docHistory = $this->getHistory($resource->getExternalId()['signatureBookId']);

        $fastParapheurUsers = $this->getUsers();
        $fastParapheurUsers = array_column($fastParapheurUsers, 'email', 'idToDisplay');

        $linkedUsers = DatabaseModel::select([
            'select' => ['id', 'concat(firstname, \' \', lastname) as name'],
            'table'  => ['users'],
            'where'  => ['external_id->>\'fastParapheur\' IS NOT NULL']
        ]);

        $assoc = [];
        foreach ($linkedUsers as $u) {
            $assoc[$u['name']] = [
                'id'   => $u['id'],
                'name' => $u['name'],
            ];
        }
        $linkedUsers = $assoc;

        $externalWorkflow = [];
        $mode = null;
        for ($i = 0; $i < count($docHistory); $i++) {
            $step = $docHistory[$i];

            if (
                in_array($step['stateName'],
                    [
                        $this->config->getValidatedState(),
                        $this->config->getValidatedVisaState()
                    ],
                    true
                )
            ) {
                $mode = $step['stateName'] === $this->config->getValidatedState() ? 'sign' : 'visa';
            }

            $displayName  = trim($step['userFullname'] ?? '');
            $isSystemAction = false;

            if (
                $displayName === '' ||
                (!isset($linkedUsers[$displayName]) && !isset($fastParapheurUsers[$displayName]))
            ) {
                // System action
                $isSystemAction = true;
                $displayName = _SYSTEM;
                $user = ['id' => null, 'name' => '-'];
            } else {
                // A known user (linked or not)
                $user = $linkedUsers[$displayName] ?? ['id' => null, 'name' => '-'];
            }

            $step['userFullname'] = $displayName;

            $processDate = new DateTimeImmutable($step['date']);
            $externalWorkflow[] = (new WorkflowItem())
                ->setUserId($user['id'])
                ->setUserDisplay($step['userFullname'] . ' (' . $user['name'] . ')')
                ->setMode($mode)
                ->setStatus($step['stateName'])
                ->setOrder($i+1)
                ->setProcessDate($processDate)
                ->setIsSystem($isSystemAction);
        }

        // Cache the workflow
        // In the future, move the code to its own service for all external sb services
        $currentDate = new DateTimeImmutable();
        $externalState = $resource->getExternalState();
        $externalState['signatureBookWorkflow']['fetchDate'] = $currentDate->format('c');
        $externalState['signatureBookWorkflow']['data'] = $externalWorkflow;
        if ($resource instanceof MainResourceInterface) {
            ResModel::update([
                'where'   => ['res_id = ?'],
                'data'    => [$resource->getResId()],
                'postSet' => [
                    'external_state' => 'jsonb_set(external_state, \'{signatureBookWorkflow}\', \'' .
                        json_encode($externalState['signatureBookWorkflow']) . '\'::jsonb)'
                ]
            ]);
        } else {
            AttachmentModel::update([
                'where'   => ['res_id = ?'],
                'data'    => [$resource->getResId()],
                'postSet' => [
                    'external_state' => 'jsonb_set(external_state, \'{signatureBookWorkflow}\', \'' .
                        json_encode($externalState['signatureBookWorkflow']) . '\'::jsonb)'
                ]
            ]);
        }

        return $externalWorkflow;
    }

    /**
     * Before calling this method, you must check is the previous call was 30 minutes ago.
     *
     * @param string            $externalDocumentId
     *
     * @return array
     * @throws CurlRequestErrorProblem
     */
    public function getHistory(string $externalDocumentId): array {
        $curlRequest = new CurlRequest();
        $curlRequest = $curlRequest->createFromArray([
            'url'       => rtrim($this->config->getUrl(), '/') . "/documents/v2/$externalDocumentId/history",
            'method'    => 'GET',
            'options' => [
                CURLOPT_SSLCERT       => $this->config->getCertPath(),
                CURLOPT_SSLCERTPASSWD => $this->config->getCertPass(),
                CURLOPT_SSLCERTTYPE   => $this->config->getCertType()
            ]
        ]);

        $curlRequest = $this->curlService->call($curlRequest);

        if ($curlRequest->getCurlResponse()->getHttpCode() >= 400) {
            throw new CurlRequestErrorProblem(
                $curlRequest->getCurlResponse()->getHttpCode(),
                $curlRequest->getCurlResponse()->getContentReturn()
            );
        }

        return $curlRequest->getCurlResponse()->getContentReturn();
    }

    /**
     * @return array[] Array of an array with string keys 'idToDisplay' and 'email'
     * @throws CurlRequestErrorProblem
     */
    public function getUsers(): array
    {
        $curlRequest = new CurlRequest();
        $curlRequest = $curlRequest->createFromArray([
            'url'       => rtrim($this->config->getUrl(), '/') .
                '/exportUsersData?siren=' . urlencode($this->config->getSubscriberId()),
            'method'    => 'GET',
            'options' => [
                CURLOPT_SSLCERT       => $this->config->getCertPath(),
                CURLOPT_SSLCERTPASSWD => $this->config->getCertPass(),
                CURLOPT_SSLCERTTYPE   => $this->config->getCertType()
            ]
        ]);
        $curlRequest = $this->curlService->call($curlRequest);

        if ($curlRequest->getCurlResponse()->getHttpCode() >= 400) {
            throw new CurlRequestErrorProblem(
                $curlRequest->getCurlResponse()->getHttpCode(),
                $curlRequest->getCurlResponse()->getContentReturn()
            );
        }

        if (empty($curlRequest->getCurlResponse()->getContentReturn()['users'] ?? null)) {
            return [];
        }

        $users = [];
        foreach ($curlRequest->getCurlResponse()->getContentReturn()['users'] as $user) {
            $users[] = [
                'idToDisplay' => trim($user['prenom'] . ' ' . $user['nom']),
                'email'       => trim($user['email'])
            ];
        }

        return $users;
    }
}