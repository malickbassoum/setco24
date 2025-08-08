<?php

/**
 * Copyright Maarch since 2008 under licence GPLv3.
 * See LICENCE.txt file at the root folder for more details.
 * This file is part of Maarch software.
 *
 */

/**
 * @brief Goodflag Api Service Interface class
 * @author dev@maarch.org
 */

namespace MaarchCourrier\ExternalSignatureBook\Domain\Goodflag\Port;

use MaarchCourrier\Core\Domain\Port\CurlErrorInterface;

interface GoodflagApiServiceInterface
{
    public function setConfig(
        GoodflagConfigInterface $goodflagConfig,
        ?GoodflagInstanceConfigInterface $goodflagInstanceConfig = null
    ): void;

    public function retrieveSignatureProfiles(): CurlErrorInterface|array;

    public function retrieveConsentPages(): CurlErrorInterface|array;

    public function retrieveUsers(?string $search): CurlErrorInterface|array;

    public function retrieveContacts(?string $search): CurlErrorInterface|array;

    public function retrieveSpecificContact(string $contactId): CurlErrorInterface|array;

    public function setCurrentUserInformations(): void;

    public function createWorkflow(GoodflagWorkflowInterface $workflow): CurlErrorInterface|array;

    public function startWorkflow(GoodflagWorkflowInterface $workflow): CurlErrorInterface|array;

    public function createDocumentBlob(
        GoodflagWorkflowInterface $workflow,
        string $documentPath
    ): CurlErrorInterface|array;

    public function createDocumentPart(
        GoodflagWorkflowInterface $workflow,
        GoodflagInstanceConfigInterface $templateGoodflag,
        string $blobId,
        string $documentFilename,
        bool $isAnnexDocument
    ): CurlErrorInterface|array;

    public function addSignaturePositionsToDocumentPart(
        string $documentPartId,
        array $signaturePositions
    ): CurlErrorInterface|array;
}
