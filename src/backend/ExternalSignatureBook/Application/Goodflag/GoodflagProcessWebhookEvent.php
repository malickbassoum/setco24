<?php

namespace MaarchCourrier\ExternalSignatureBook\Application\Goodflag;

use DateTime;
use Exception;
use MaarchCourrier\Attachment\Infrastructure\Repository\AttachmentRepository;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagWorkflowDatabaseServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagWehbookEventNotValid;

class GoodflagProcessWebhookEvent
{
    public function __construct(
        private readonly GoodflagRetrieveConfiguration $goodflagConfiguration,
        private readonly GoodflagApiServiceInterface $goodflagApiService,
        private readonly GoodflagCheckWebhookEvent $checkWebhookEvent,
        private readonly MainResourceRepositoryInterface $mainResourceRepository,
        private readonly AttachmentRepository $attachmentRepository,
        private readonly GoodflagWorkflowDatabaseServiceInterface $workflowDatabaseService
    ) {
    }


    /**
     * @param string $webhookEventId
     * @param string $eventType
     * @return void
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagWehbookEventNotValid
     * @throws Exception
     */
    public function execute(string $webhookEventId, string $eventType): void
    {
        if ($this->checkWebhookEvent->isValid($webhookEventId)) {
            $config = $this->goodflagConfiguration->retrieveAccountConfiguration();
            $this->goodflagApiService->setConfig($config);

            $webhookEvent = $this->goodflagApiService->retrieveWebhookEvent($webhookEventId);
            if ($eventType === 'recipientRefused') {
                $this->processRefuseEvent($webhookEvent['workflowId']);
            } elseif ($eventType === 'recipientFinished') {
                $this->processSignEvent($webhookEvent['workflowId']);
            } elseif ($eventType === 'workflowStopped') {
                // TODO : Archivage du workflow goodflag
                $this->goodflagApiService->archiveWorkflow($webhookEvent['workflowId']);
            } elseif ($eventType === 'workflowFinished') {
                // TODO : Récupération des documents signés
                // TODO : Création de la version signée de la pièce
                // TODO : Récupération du faisceau de preuves
                // TODO : Ajout du faisceau de preuves en tant que PJ
                // TODO : Archivage du workflow goodflag

                $this->goodflagApiService->archiveWorkflow($webhookEvent['workflowId']);
            }

            // TODO : Ajout dans l'historique
        } else {
            throw new GoodflagWehbookEventNotValid($webhookEventId);
        }
    }

    /**
     * @param string $workflowId
     * @return void
     * @throws Exception
     */
    private function processRefuseEvent(string $workflowId): void
    {
        $workflow = $this->goodflagApiService->retrieveWorkflow($workflowId);

        $relativeStep = [];
        foreach ($workflow['steps'] as $numStep => $step) {
            for ($i = count($step['logs']) - 1; $i >= 0; $i--) {
                $log = $step['logs'][$i];
                if ($log['operation'] === 'refuse') {
                    $relativeStep = [
                        'step'            => $numStep + 1,
                        'timestamp'       => $log['created'],
                        'recipientEmail'  => $log['recipientEmail'],
                        'recipientUserId' => $log['recipientUserId'] ?? null,
                        'noteContent'     => $log['reason']
                    ];
                    break;
                }
            }
        }

        $documents = $this->workflowDatabaseService->retrieveResourcesByWorkflowId($workflowId);
        $currentWorkflow = [];
        if (isset($documents['resources']) && count($documents['resources']) > 0) {
            foreach ($documents['resources'] as $doc) {
                $mainResource = $this->mainResourceRepository->getMainResourceByResId($doc['res_id']);
                $currentWorkflow = $mainResource->getExternalState()['signatureBookWorkflow'];

                break;
            }
        } elseif (isset($documents['attachments']) && count($documents['attachments']) > 0) {
            foreach ($documents['attachments'] as $doc) {
                $attachment = $this->attachmentRepository->getAttachmentByResId($doc['res_id']);
                $currentWorkflow = $attachment->getExternalState()['signatureBookWorkflow'];

                break;
            }
        } else {
            throw new Exception('No workflow found');
        }

        foreach ($currentWorkflow['workflow'] as $key => $workflowStep) {
            if (
                $workflowStep['step'] === $relativeStep['step'] &&
                ((isset($workflowStep['id']) && $workflowStep['id'] === $relativeStep['recipientUserId']) ||
                    (isset($workflowStep['email']) && $workflowStep['email'] === $relativeStep['recipientEmail']))
            ) {
                $currentWorkflow['workflow'][$key]['status'] = 'refused';
                $currentWorkflow['workflow'][$key]['processedDate'] = (new DateTime())
                    ->setTimestamp(intval($relativeStep['timestamp']) / 1000)
                    ->format('c');
                $currentWorkflow['workflow'][$key]['note'] = $relativeStep['noteContent'];
                break;
            }
        }

        $this->workflowDatabaseService->updateWorkflowStateInDatabase(
            $workflowId,
            $currentWorkflow['workflow']
        );

        // TODO : Ajout de la note avec le motif
    }

    /**
     * @param string $workflowId
     * @return void
     * @throws Exception
     */
    private function processSignEvent(string $workflowId): void
    {
        $workflow = $this->goodflagApiService->retrieveWorkflow($workflowId);

        $relativeStep = [];
        foreach ($workflow['steps'] as $numStep => $step) {
            for ($i = count($step['logs']) - 1; $i >= 0; $i--) {
                $log = $step['logs'][$i];
                if ($log['operation'] === 'sign') {
                    $relativeStep = [
                        'step'            => $numStep + 1,
                        'timestamp'       => $log['created'],
                        'recipientEmail'  => $log['recipientEmail'],
                        'recipientUserId' => $log['recipientUserId'] ?? null
                    ];
                    break;
                }
            }
        }

        $documents = $this->workflowDatabaseService->retrieveResourcesByWorkflowId($workflowId);
        $currentWorkflow = [];
        if (isset($documents['resources']) && count($documents['resources']) > 0) {
            foreach ($documents['resources'] as $doc) {
                $mainResource = $this->mainResourceRepository->getMainResourceByResId($doc['res_id']);
                $currentWorkflow = $mainResource->getExternalState()['signatureBookWorkflow'];

                break;
            }
        } elseif (isset($documents['attachments']) && count($documents['attachments']) > 0) {
            foreach ($documents['attachments'] as $doc) {
                $attachment = $this->attachmentRepository->getAttachmentByResId($doc['res_id']);
                $currentWorkflow = $attachment->getExternalState()['signatureBookWorkflow'];

                break;
            }
        } else {
            throw new Exception('No workflow found');
        }


        foreach ($currentWorkflow['workflow'] as $key => $workflowStep) {
            if (
                $workflowStep['step'] === $relativeStep['step'] &&
                ((isset($workflowStep['id']) && $workflowStep['id'] === $relativeStep['recipientUserId']) ||
                    (isset($workflowStep['email']) && $workflowStep['email'] === $relativeStep['recipientEmail']))
            ) {
                $currentWorkflow['workflow'][$key]['status'] = 'signed';
                $currentWorkflow['workflow'][$key]['processedDate'] = (new DateTime())
                    ->setTimestamp(intval($relativeStep['timestamp']) / 1000)
                    ->format('c');
                break;
            }
        }

        $this->workflowDatabaseService->updateWorkflowStateInDatabase(
            $workflowId,
            $currentWorkflow['workflow']
        );
    }
}
