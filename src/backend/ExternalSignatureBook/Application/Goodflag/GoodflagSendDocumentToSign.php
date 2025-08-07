<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Send Document To Sign class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\Attachment\Port\AttachmentRepositoryInterface;
use MaarchCourrier\Core\Domain\MainResource\Port\MainResourceRepositoryInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\GoodflagWorkflow;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\GoodflagWorkflowItem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagConfigNotFoundProblem;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Problem\GoodflagTemplateIdNotFound;
use Random\RandomException;

class GoodflagSendDocumentToSign
{
    public function __construct(
        private readonly GoodflagRetrieveConfiguration $goodflagConfiguration,
        private readonly GoodflagApiServiceInterface $goodflagApiService,
        private readonly MainResourceRepositoryInterface $mainResourceRepository,
        private readonly AttachmentRepositoryInterface $attachmentRepository
    ) {
    }

    /**
     * @param int $resId
     * @param string $templateGoodflagId
     * @param array $steps
     * @param array $documentsToSign
     * @return array
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     * @throws RandomException
     */
    public function execute(
        int $resId,
        string $templateGoodflagId,
        array $steps,
        array $documentsToSign
    ): array {
        // Step 1 : Récupération de la configuration de Goodflag
        $config = $this->goodflagConfiguration->retrieveAccountConfiguration();
        $this->goodflagApiService->setConfig($config);
        $templateGoodflag = $this->goodflagConfiguration->retrieveTemplateConfiguration($templateGoodflagId);

        // Step 2 : Création du workflow
        $workflow = (new GoodflagWorkflow())
            ->setName($this->generateWorkflowName());

        foreach ($steps as $step) {
            $currentStep = (new GoodflagWorkflowItem())
                ->setConsentPageId($templateGoodflag->getConsentPageId())
                ->setEmail($step['email'])
                ->setlastname($step['lastname'])
                ->setfirstname($step['firstname']);
            $workflow->addStep($currentStep);
        }

        $goodflagWorkflow = $this->goodflagApiService->createWorkflow($workflow);
        $workflow->setId($goodflagWorkflow['id']);

        // Step 3 : Ajout du/des documents
        // 3.1 : Récupération du document principal s'il n'est pas dans les pièces à signer
        // et l'ajouter en tant qu'annexe au circuit

        //requête 1 : /workflows/wfl_GVi7KGmJt2L5KoK2MGXAAgyH/blobs
        // Besoin du chemin du fichier seulement
        // On récupère l'id du blob + le hash
        //requête 2 : /workflows/wfl_GVi7KGmJt2L5KoK2MGXAAgyH/blobs/parts?createDocuments=true&ignoreAttachments=true&unzip=false&convertToPdf=false
        // Besoin de l'id du blob + du nom du fichier
        // On récupère l'id du document
        //requête 3 : /documents/doc_AiWCWkWtevdGzSNZN8bMNmB3
        // besoin des positions de signature

        // 3.2 : Pour chaque document à signer, l'ajouter au circuit

        // Step 4 : Démarrer le workflow
        $this->goodflagApiService->startWorkflow($workflow);

        $sentResource = [
            'resource' => null,
            'attachments' => []
        ];
        return [
            'sended' => [
                'letterbox_coll'   => [
                    $resId => $sentResource['resource'] ?? null
                ],
                'attachments_coll' => $sentResource['attachments']
            ]
        ];
    }

    /**
     * Generates a unique workflow name by combining a timestamp and a random string.
     *
     * @return string Returns the generated workflow name in the format "MaarchCourrier_{timestamp}_{randomString}".
     * @throws RandomException
     */
    private function generateWorkflowName(): string
    {
        $timestamp = time();
        $randomString = bin2hex(random_bytes(4));
        return "MaarchCourrier_{$timestamp}_{$randomString}";
    }
}
