<?php

/**
 * Copyright Maarch since 2008 under license GPLv3.
 * See the LICENSE.txt file in the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Retrieve and Save Signed File class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Application\Goodflag;

use MaarchCourrier\Core\Domain\SignatureBook\Port\CreateVersionServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagApiServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagWorkflowDatabaseServiceInterface;
use MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port\GoodflagWorkflowInterface;

class GoodflagRetrieveAndSaveSignedFile
{
    public function __construct(
        private readonly GoodflagRetrieveConfiguration $goodflagConfiguration,
        private readonly GoodflagApiServiceInterface $goodflagApiService,
        private readonly GoodflagWorkflowDatabaseServiceInterface $workflowDatabaseService,
        private readonly CreateVersionServiceInterface $createVersionService
    ) {
    }

    public function execute(GoodflagWorkflowInterface $workflow): void
    {
        // Récupération des documents concernés par le workflow
        // Etape 1 : Récupération des pièces signées
        // Etape 2 : Sauvegarde des pièces en tant que nouvelles versions

        $documents = $this->workflowDatabaseService->retrieveResourcesByWorkflowId($workflow->getId());

        if (isset($documents['resources']) && count($documents['resources']) > 0) {
            foreach ($documents['resources'] as $doc) {
                $documentId = $doc['documentid'];
                $goodflagDocument = $this->goodflagApiService->retrieveDocument($documentId);
                $hashPart = $this->hashToHex($goodflagDocument['parts'][0]['hash']);

                $signedDoc = base64_encode($this->goodflagApiService->downloadDocumentPart($documentId, $hashPart));
            }
        }

        if (isset($documents['attachments']) && count($documents['attachments']) > 0) {
            foreach ($documents['attachments'] as $doc) {
                $documentId = $doc['documentid'];
                $goodflagDocument = $this->goodflagApiService->retrieveDocument($documentId);
                $hashPart = $this->hashToHex($goodflagDocument['parts'][0]['hash']);

                $signedDoc = base64_encode($this->goodflagApiService->downloadDocumentPart($documentId, $hashPart));
            }
        }
    }

    private function hashToHex(string $hash): string
    {
        return bin2hex(base64_decode($hash, true));
    }
}
