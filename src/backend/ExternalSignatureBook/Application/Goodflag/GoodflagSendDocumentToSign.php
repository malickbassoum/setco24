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
     * @param string $templateGoodflagId
     * @param array $steps
     * @param array $documentsToSign
     * @throws GoodflagConfigNotFoundProblem
     * @throws GoodflagTemplateIdNotFound
     */
    public function execute(
        string $templateGoodflagId,
        array $steps,
        array $documentsToSign
    ): void {
        // Step 1 : Récupération de la configuration de Goodflag
        $config = $this->goodflagConfiguration->retrieveAccountConfiguration();
        $this->goodflagApiService->setConfig($config);
        $templateGoodflag = $this->goodflagConfiguration->retrieveTemplateConfiguration($templateGoodflagId);

        // Step 2 : Création du workflow
        $workflow = (new GoodflagWorkflow())
            ->setName('MaarchCourrier workflow'); // à changer avec un nom random

        foreach ($steps as $step) {
            $currentStep = (new GoodflagWorkflowItem())
                ->setConsentPageId($templateGoodflag->getConsentPageId())
                ->setEmail($step['email'])
                ->setlastname($step['lastname'])
                ->setfirstname($step['firstname']);
            $workflow->addStep($currentStep);
        }

        $goodflagWorkflow = $this->goodflagApiService->createWorkflow($workflow);

        // Step 3 : Ajout du/des documents
        // 3.1 : Récupération du document principal s'il n'est pas dans les pièces à signer
        // et l'ajouter en tant qu'annexe au circuit
        // 3.2 : Pour chaque
        // Step 4 : Démarrer le workflow
    }
}
